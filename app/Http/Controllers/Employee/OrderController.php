<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', "%{$term}%")
                    ->orWhereHas('user', function ($uq) use ($term) {
                        $uq->where('name', 'like', "%{$term}%");
                    });
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('employee.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user.customerProfile',
            'items.service',
            'files',
            'paymentProofs.verifier',
            'materials.inventoryItem',
        ]);

        return view('employee.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'target_status' => 'required|in:diproses,selesai,diambil',
        ]);

        $actor = $request->user();
        $target = $request->target_status;

        try {
            match ($target) {
                'diproses' => $this->orderService->transitionToProcessing($order, $actor),
                'selesai' => $this->orderService->transitionToCompleted($order, $actor),
                'diambil' => $this->orderService->transitionToPickedUp($order, $actor),
            };

            return back()->with('success', "Status pesanan #{$order->order_number} berhasil diubah menjadi " . ucfirst($target) . '.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

