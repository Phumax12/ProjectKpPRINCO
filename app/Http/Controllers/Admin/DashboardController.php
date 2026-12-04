<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Real DB aggregation for orders per status
        $statusCounts = [
            'menunggu' => Order::where('status', 'menunggu')->count(),
            'diproses' => Order::where('status', 'diproses')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'diambil' => Order::where('status', 'diambil')->count(),
            'batal' => Order::where('status', 'batal')->count(),
        ];

        // Verified sales (excluding cancelled orders)
        $totalSalesVerified = (float) Order::where('payment_status', 'terverifikasi')
            ->where('status', '!=', 'batal')
            ->sum('total_price');

        // Sales today
        $salesToday = (float) Order::where('payment_status', 'terverifikasi')
            ->where('status', '!=', 'batal')
            ->whereDate('created_at', today())
            ->sum('total_price');

        // Pending payments awaiting verification
        $pendingPaymentsCount = PaymentProof::where('status', 'menunggu_verifikasi')->count();

        // Low stock alerts
        $lowStockItems = InventoryItem::whereColumn('current_stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->get();

        // Recent 8 orders
        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(8)
            ->get();

        $totalCustomers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact(
            'statusCounts',
            'totalSalesVerified',
            'salesToday',
            'pendingPaymentsCount',
            'lowStockItems',
            'recentOrders',
            'totalCustomers'
        ));
    }
}

