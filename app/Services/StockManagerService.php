<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderMaterial;
use App\Models\Service;
use App\Models\ServiceMaterial;
use Exception;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockManagerService
{
    /**
     * Determine and record required materials for an order if not yet attached.
     */
    public function setupOrderMaterials(Order $order): void
    {
        if ($order->materials()->exists()) {
            return;
        }

        foreach ($order->items as $item) {
            $service = Service::with('materials.inventoryItem')->find($item->service_id);
            if (!$service) {
                continue;
            }

            // Check if service has mapped materials
            if ($service->materials->isNotEmpty()) {
                foreach ($service->materials as $mapping) {
                    $multiplier = (float) $mapping->multiplier;
                    $qtyNeeded = $multiplier * $item->page_count * $item->quantity;

                    // If duplex / bolak-balik is chosen and material is paper, calculate sheets as ceil(pages/2) * copies
                    if (is_array($item->selected_options)) {
                        foreach ($item->selected_options as $opt) {
                            if (isset($opt['option_type']) && $opt['option_type'] === 'side_type' && str_contains(strtolower($opt['option_name'] ?? ''), 'bolak-balik')) {
                                $qtyNeeded = ceil($item->page_count / 2) * $item->quantity * $multiplier;
                            }
                        }
                    }

                    if ($qtyNeeded > 0) {
                        OrderMaterial::create([
                            'order_id' => $order->id,
                            'inventory_item_id' => $mapping->inventory_item_id,
                            'quantity' => $qtyNeeded,
                            'is_deducted' => false,
                        ]);
                    }
                }
            } else {
                // Fallback default mapping based on service category
                $defaultItem = null;
                if (in_array($service->category, ['print', 'fotokopi'], true)) {
                    $defaultItem = InventoryItem::where('sku', 'KRT-HVS-A4-70')->first();
                } elseif ($service->category === 'jilid') {
                    $defaultItem = InventoryItem::where('sku', 'ATK-MIKA-BENING')->first();
                } elseif ($service->category === 'laminasi') {
                    $defaultItem = InventoryItem::where('sku', 'ATK-PLASTIK-LAMINASI')->first();
                }

                if ($defaultItem) {
                    $qtyNeeded = (float) ($item->page_count * $item->quantity);
                    if ($service->category === 'jilid') {
                        $qtyNeeded = 2.0 * $item->quantity; // front and back cover
                    }
                    OrderMaterial::create([
                        'order_id' => $order->id,
                        'inventory_item_id' => $defaultItem->id,
                        'quantity' => $qtyNeeded,
                        'is_deducted' => false,
                    ]);
                }
            }
        }
    }

    /**
     * Check if materials for this order are currently available in sufficient quantity.
     *
     * @param Order $order
     * @return array ['can_fulfill' => bool, 'shortages' => array]
     */
    public function checkAvailability(Order $order): array
    {
        $this->setupOrderMaterials($order);
        $order->load('materials.inventoryItem');

        $shortages = [];

        // Group total needed per inventory item in this order
        $groupedNeeds = [];
        foreach ($order->materials as $mat) {
            if ($mat->is_deducted) {
                continue; // Already deducted
            }
            $itemId = $mat->inventory_item_id;
            $groupedNeeds[$itemId] = ($groupedNeeds[$itemId] ?? 0.0) + (float) $mat->quantity;
        }

        foreach ($groupedNeeds as $itemId => $neededQty) {
            $item = InventoryItem::find($itemId);
            if (!$item || (float) $item->current_stock < $neededQty) {
                $currentStock = $item ? (float) $item->current_stock : 0.0;
                $shortages[] = [
                    'item_id' => $itemId,
                    'sku' => $item?->sku ?? 'UNKNOWN',
                    'name' => $item?->name ?? 'Barang tidak ditemukan',
                    'unit' => $item?->unit ?? 'satuan',
                    'needed' => $neededQty,
                    'available' => $currentStock,
                    'deficit' => $neededQty - $currentStock,
                ];
            }
        }

        return [
            'can_fulfill' => empty($shortages),
            'shortages' => $shortages,
        ];
    }

    /**
     * Deduct stock atomically and idempotently for an order.
     *
     * @throws RuntimeException If stock is insufficient or order materials already deducted.
     */
    public function deductStockForOrder(Order $order, int $actorId): void
    {
        $this->setupOrderMaterials($order);

        DB::transaction(function () use ($order, $actorId) {
            // Check if any materials need deduction
            $materials = OrderMaterial::where('order_id', $order->id)
                ->where('is_deducted', false)
                ->get();

            if ($materials->isEmpty()) {
                // If materials were already deducted, ensure idempotency
                return;
            }

            // Aggregate requirements per item
            $requirements = [];
            foreach ($materials as $mat) {
                $requirements[$mat->inventory_item_id] = ($requirements[$mat->inventory_item_id] ?? 0.0) + (float) $mat->quantity;
            }

            // Lock inventory rows in ordered order to prevent deadlocks
            $itemIds = array_keys($requirements);
            sort($itemIds);

            $lockedItems = InventoryItem::whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Verify sufficiency under lock
            $shortages = [];
            foreach ($requirements as $itemId => $needed) {
                $item = $lockedItems->get($itemId);
                if (!$item || (float) $item->current_stock < $needed) {
                    $available = $item ? (float) $item->current_stock : 0.0;
                    $shortages[] = sprintf(
                        '%s (Dibutuhkan: %s %s, Tersedia: %s %s)',
                        $item?->name ?? "Item #$itemId",
                        $needed,
                        $item?->unit ?? '',
                        $available,
                        $item?->unit ?? ''
                    );
                }
            }

            if (!empty($shortages)) {
                throw new RuntimeException('Stok bahan tidak mencukupi untuk memproses pesanan: ' . implode(', ', $shortages));
            }

            // Perform deductions and record movements
            foreach ($requirements as $itemId => $needed) {
                /** @var InventoryItem $item */
                $item = $lockedItems->get($itemId);
                $before = (float) $item->current_stock;
                $after = $before - $needed;

                $item->current_stock = $after;
                $item->save();

                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'type' => 'out',
                    'quantity' => $needed,
                    'before_stock' => $before,
                    'after_stock' => $after,
                    'reason' => 'Pemakaian bahan untuk pesanan #' . $order->order_number,
                    'user_id' => $actorId,
                    'order_id' => $order->id,
                ]);
            }

            // Mark order materials as deducted
            OrderMaterial::where('order_id', $order->id)
                ->where('is_deducted', false)
                ->update([
                    'is_deducted' => true,
                    'deducted_at' => now(),
                ]);
        });
    }

    /**
     * Restore stock manually with explicit assessment when an order is cancelled.
     */
    public function restoreStock(Order $order, array $itemsToRestore, int $actorId, string $reason): void
    {
        DB::transaction(function () use ($order, $itemsToRestore, $actorId, $reason) {
            foreach ($itemsToRestore as $restore) {
                $itemId = $restore['item_id'];
                $qty = (float) $restore['quantity'];

                if ($qty <= 0) {
                    continue;
                }

                $item = InventoryItem::where('id', $itemId)->lockForUpdate()->firstOrFail();
                $before = (float) $item->current_stock;
                $after = $before + $qty;

                $item->current_stock = $after;
                $item->save();

                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $qty,
                    'before_stock' => $before,
                    'after_stock' => $after,
                    'reason' => 'Pengembalian bahan pesanan #' . $order->order_number . ': ' . $reason,
                    'user_id' => $actorId,
                    'order_id' => $order->id,
                ]);
            }
        });
    }
}

