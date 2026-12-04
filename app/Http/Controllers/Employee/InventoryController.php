<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return view('employee.inventory.index', compact('items', 'lowStockCount'));
    }

    public function adjustStock(Request $request, InventoryItem $item): RedirectResponse
    {
        $request->validate([
            'type' => 'required|in:in,adjustment',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Wajib mencantumkan alasan perubahan stok.',
        ]);

        DB::beginTransaction();
        try {
            $lockedItem = InventoryItem::where('id', $item->id)->lockForUpdate()->firstOrFail();
            $before = (float) $lockedItem->current_stock;
            $qty = (float) $request->quantity;

            if ($request->type === 'in') {
                $after = $before + $qty;
            } else {
                $after = $qty;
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

            ActivityLog::log($request->user()->id, 'employee_adjust_stock', InventoryItem::class, $lockedItem->id, [
                'type' => $request->type,
                'before' => $before,
                'after' => $after,
                'reason' => $request->reason,
            ]);

            DB::commit();

            return back()->with('success', "Stok {$lockedItem->name} berhasil diperbarui.");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal mengubah stok: ' . $e->getMessage()]);
        }
    }

    public function movements(InventoryItem $item): View
    {
        $movements = $item->movements()->with(['user', 'order'])->paginate(20);
        return view('employee.inventory.movements', compact('item', 'movements'));
    }
}

