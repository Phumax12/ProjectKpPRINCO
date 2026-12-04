<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $waitingOrders = Order::where('status', 'menunggu')
            ->with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        $processingOrders = Order::where('status', 'diproses')
            ->with(['user', 'items'])
            ->latest()
            ->take(5)
            ->get();

        $waitingCount = Order::where('status', 'menunggu')->count();
        $processingCount = Order::where('status', 'diproses')->count();
        $completedTodayCount = Order::where('status', 'selesai')->whereDate('completed_at', today())->count();

        $pendingPaymentsCount = PaymentProof::where('status', 'menunggu_verifikasi')->count();

        $lowStockItems = InventoryItem::whereColumn('current_stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->get();

        return view('employee.dashboard', compact(
            'waitingOrders',
            'processingOrders',
            'waitingCount',
            'processingCount',
            'completedTodayCount',
            'pendingPaymentsCount',
            'lowStockItems'
        ));
    }
}

