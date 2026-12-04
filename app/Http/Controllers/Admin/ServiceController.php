<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\ServiceMaterial;
use App\Models\ServiceOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::with(['options', 'materials.inventoryItem'])
            ->latest()
            ->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $inventoryItems = InventoryItem::where('is_active', true)->get();
        return view('admin.services.create', compact('inventoryItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'unit' => 'required|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $service = Service::create([
            'name' => $request->name,
            'category' => strtolower($request->category),
            'description' => $request->description,
            'unit' => $request->unit,
            'base_price' => $request->base_price,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::log($request->user()->id, 'create_service', Service::class, $service->id, [
            'name' => $service->name,
            'base_price' => $service->base_price,
        ]);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Layanan berhasil dibuat. Silakan tambahkan opsi atau bahan bila diperlukan.');
    }

    public function edit(Service $service): View
    {
        $service->load(['options', 'materials.inventoryItem']);
        $inventoryItems = InventoryItem::where('is_active', true)->get();

        return view('admin.services.edit', compact('service', 'inventoryItems'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'unit' => 'required|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $oldPrice = $service->base_price;

        $service->update([
            'name' => $request->name,
            'category' => strtolower($request->category),
            'description' => $request->description,
            'unit' => $request->unit,
            'base_price' => $request->base_price,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::log($request->user()->id, 'update_service', Service::class, $service->id, [
            'name' => $service->name,
            'old_price' => $oldPrice,
            'new_price' => $service->base_price,
        ]);

        return back()->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function storeOption(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'option_type' => 'required|string|max:100',
            'option_name' => 'required|string|max:255',
            'additional_price' => 'required|numeric|min:0',
        ]);

        $option = ServiceOption::create([
            'service_id' => $service->id,
            'option_type' => strtolower($request->option_type),
            'option_name' => $request->option_name,
            'additional_price' => $request->additional_price,
            'is_active' => true,
        ]);

        ActivityLog::log($request->user()->id, 'add_service_option', ServiceOption::class, $option->id, [
            'service' => $service->name,
            'option' => $option->option_name,
        ]);

        return back()->with('success', 'Opsi layanan berhasil ditambahkan.');
    }

    public function deleteOption(Request $request, Service $service, ServiceOption $option): RedirectResponse
    {
        if ($option->service_id !== $service->id) {
            abort(404);
        }

        $option->delete();

        ActivityLog::log($request->user()->id, 'delete_service_option', ServiceOption::class, $option->id, [
            'service' => $service->name,
        ]);

        return back()->with('success', 'Opsi layanan berhasil dihapus.');
    }

    public function syncMaterial(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'multiplier' => 'required|numeric|min:0.0001',
        ]);

        ServiceMaterial::updateOrCreate(
            [
                'service_id' => $service->id,
                'inventory_item_id' => $request->inventory_item_id,
            ],
            [
                'multiplier' => $request->multiplier,
            ]
        );

        return back()->with('success', 'Bahan pemakaian untuk layanan berhasil diperbarui.');
    }

    public function deleteMaterial(Request $request, Service $service, ServiceMaterial $material): RedirectResponse
    {
        if ($material->service_id !== $service->id) {
            abort(404);
        }

        $material->delete();

        return back()->with('success', 'Pemetaan bahan berhasil dihapus.');
    }
}

