<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderFile;
use App\Models\OrderItem;
use App\Models\Service;
use App\Services\OrderService;
use App\Services\PriceCalculatorService;
use App\Services\StockManagerService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected PriceCalculatorService $priceCalculator,
        protected OrderService $orderService,
        protected StockManagerService $stockManager
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Order::where('user_id', $user->id)
            ->with(['items', 'files'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    public function create(): View
    {
        $services = Service::active()
            ->with(['activeOptions'])
            ->get();

        return view('customer.orders.create', compact('services'));
    }

    /**
     * AJAX endpoint to compute price live on the form.
     */
    public function calculatePrice(Request $request): JsonResponse
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'page_count' => 'required|integer|min:1|max:10000',
            'quantity' => 'required|integer|min:1|max:1000',
            'options' => 'nullable|array',
            'options.*' => 'integer|exists:service_options,id',
        ]);

        $service = Service::active()->findOrFail($request->service_id);
        $options = $request->input('options', []);

        try {
            $calculation = $this->priceCalculator->calculate(
                $service,
                (int) $request->page_count,
                (int) $request->quantity,
                $options
            );

            return response()->json([
                'success' => true,
                'data' => $calculation,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'page_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer', 'exists:service_options,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'file' => [
                'required',
                'file',
                'max:' . config('printco.max_file_size_kb', 20480),
                'mimes:' . implode(',', config('printco.allowed_extensions', ['pdf', 'docx', 'doc', 'jpg', 'jpeg', 'png'])),
            ],
        ], [
            'file.max' => 'Ukuran berkas tidak boleh melebihi 20 MB.',
            'file.mimes' => 'Format berkas hanya boleh berupa PDF, DOCX, JPG, JPEG, atau PNG.',
            'page_count.min' => 'Jumlah halaman minimal 1.',
            'quantity.min' => 'Jumlah salinan minimal 1.',
        ]);

        $user = $request->user();
        $service = Service::active()->findOrFail($request->service_id);
        $selectedOptions = $request->input('options', []);

        // Server-side recalculation of pricing
        $calculation = $this->priceCalculator->calculate(
            $service,
            (int) $request->page_count,
            (int) $request->quantity,
            $selectedOptions
        );

        $orderNumber = $this->orderService->generateOrderNumber();
        $uploadedFile = $request->file('file');

        DB::beginTransaction();
        try {
            // Save file in private disk
            $filename = sprintf('%s_%s.%s', $orderNumber, Str::random(12), $uploadedFile->getClientOriginalExtension());
            $storagePath = $uploadedFile->storeAs('orders', $filename, 'private');

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'status' => 'menunggu',
                'payment_status' => 'belum_dibayar',
                'subtotal' => $calculation['subtotal'],
                'additional_fee' => 0.00,
                'total_price' => $calculation['subtotal'],
                'notes' => $request->notes,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'service_id' => $service->id,
                'service_name_snapshot' => $service->name,
                'unit_price_snapshot' => $calculation['unit_price'],
                'quantity' => $calculation['quantity'],
                'page_count' => $calculation['page_count'],
                'selected_options' => $calculation['options'],
                'subtotal' => $calculation['subtotal'],
            ]);

            OrderFile::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'storage_path' => $storagePath,
                'mime_type' => $uploadedFile->getClientMimeType() ?: 'application/octet-stream',
                'file_size' => $uploadedFile->getSize(),
            ]);

            // Set up initial material requirements
            $this->stockManager->setupOrderMaterials($order);

            // Dashboard notification for customer
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Pesanan Berhasil Dibuat',
                'message' => "Pesanan #{$order->order_number} berhasil dibuat. Silakan lakukan pembayaran agar pesanan dapat segera diproses.",
                'link' => route('customer.orders.show', $order),
            ]);

            ActivityLog::log($user->id, 'create_order', Order::class, $order->id, [
                'order_number' => $order->order_number,
                'total_price' => $order->total_price,
            ]);

            DB::commit();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', "Pesanan #{$order->order_number} berhasil dibuat! Silakan lanjutkan pembayaran.");
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($storagePath) && Storage::disk('private')->exists($storagePath)) {
                Storage::disk('private')->delete($storagePath);
            }

            return back()->withInput()->withErrors(['error' => 'Gagal membuat pesanan: ' . $e->getMessage()]);
        }
    }

    public function show(Request $request, Order $order): View
    {
        $user = $request->user();

        // Enforce IDOR protection: only owner or staff can view
        if (!$user->isStaff() && $order->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak melihat pesanan ini.');
        }

        $order->load(['items.service', 'files', 'paymentProofs.verifier', 'materials.inventoryItem']);

        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();

        // Enforce authorization
        if (!$user->isStaff() && $order->user_id !== $user->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {
            $this->orderService->cancelOrder($order, $user, $request->reason);
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

