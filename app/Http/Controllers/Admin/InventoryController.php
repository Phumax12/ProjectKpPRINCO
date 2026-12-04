<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = InventoryItem::withCount('movements')->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            });
        }

        $items = $query->paginate(15)->withQueryString();

        $lowStockCount = InventoryItem::whereColumn('current_stock', '<=', 'min_stock')->where('is_active', true)->count();

        return view('admin.inventory.index', compact('items', 'lowStockCount'));
    }

    public function create(): View
    {
        return view('admin.inventory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'sku' => 'required|string|max:100|unique:inventory_items,sku',
            'name' => 'required|string|max:255',
            'category' => 'required|in:kertas,atk',
            'unit' => 'required|string|max:50',
            'current_stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $item = InventoryItem::create([
                'sku' => strtoupper($request->sku),
                'name' => $request->name,
                'category' => $request->category,
                'unit' => $request->unit,
                'current_stock' => $request->current_stock,
                'min_stock' => $request->min_stock,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ((float) $request->current_stock > 0) {
                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $request->current_stock,
                    'before_stock' => 0,
                    'after_stock' => $request->current_stock,
                    'reason' => 'Stok awal saat penambahan item',
                    'user_id' => $request->user()->id,
                ]);
            }

            ActivityLog::log($request->user()->id, 'create_inventory_item', InventoryItem::class, $item->id, [
                'sku' => $item->sku,
                'name' => $item->name,
            ]);

            DB::commit();

            return redirect()->route('admin.inventory.index')->with('success', "Item inventori {$item->name} berhasil ditambahkan.");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan item inventori: ' . $e->getMessage()]);
        }
    }

    public function edit(InventoryItem $item): View
    {
        return view('admin.inventory.edit', compact('item'));
    }

    public function update(Request $request, InventoryItem $item): RedirectResponse
    {
        $request->validate([
            'sku' => ['required', 'string', 'max:100', Rule::unique('inventory_items')->ignore($item->id)],
            'name' => 'required|string|max:255',
            'category' => 'required|in:kertas,atk',
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $item->update([
            'sku' => strtoupper($request->sku),
            'name' => $request->name,
            'category' => $request->category,
            'unit' => $request->unit,
            'min_stock' => $request->min_stock,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::log($request->user()->id, 'update_inventory_item', InventoryItem::class, $item->id);

        return redirect()->route('admin.inventory.index')->with('success', "Item {$item->name} berhasil diperbarui.");
    }

    public function adjustStock(Request $request, InventoryItem $item): RedirectResponse
    {
        $request->validate([
            'type' => 'required|in:in,adjustment',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Wajib mencantumkan alasan penyesuaian/pemasukan stok.',
            'quantity.min' => 'Jumlah stok harus lebih besar dari 0.',
        ]);

        DB::beginTransaction();
        try {
            $lockedItem = InventoryItem::where('id', $item->id)->lockForUpdate()->firstOrFail();
            $before = (float) $lockedItem->current_stock;
            $qty = (float) $request->quantity;

            if ($request->type === 'in') {
                $after = $before + $qty;
            } else {
                // Adjustment to absolute value or delta? Let's treat adjustment as target or difference
                // In standard inventory: if adjustment type is selected, quantity is the new actual physical stock count
                $after = $qty;
                $delta = $after - $before;
            }

            $lockedItem->current_stock = $after;
            $lockedItem->save();

            InventoryMovement::create([
                'inventory_item_id' => $lockedItem->id,
                'type' => $request->type,
                'quantity' => $request->type === 'in' ? $qty : abs($after - $before),
                'before_stock' => $before,
                'after_stock' => $after,
                'reason' => $request->reason,
                'user_id' => $request->user()->id,
            ]);

            ActivityLog::log($request->user()->id, 'adjust_stock', InventoryItem::class, $lockedItem->id, [
                'type' => $request->type,
                'before' => $before,
                'after' => $after,
                'reason' => $request->reason,
            ]);

            DB::commit();

            return back()->with('success', "Stok {$lockedItem->name} berhasil diperbarui menjadi {$after} {$lockedItem->unit}.");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal mengubah stok: ' . $e->getMessage()]);
        }
    }

    public function movements(InventoryItem $item): View
    {
        $movements = $item->movements()->with(['user', 'order'])->paginate(20);
        return view('admin.inventory.movements', compact('item', 'movements'));
    }
}

