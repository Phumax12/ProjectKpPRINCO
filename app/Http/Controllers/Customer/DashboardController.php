<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->latest()
            ->get();

        $pendingPaymentsCount = Order::where('user_id', $user->id)
            ->where('payment_status', 'belum_dibayar')
            ->where('status', '!=', 'batal')
            ->count();

        $completedOrdersCount = Order::where('user_id', $user->id)
            ->whereIn('status', ['selesai', 'diambil'])
            ->count();

        $recentOrders = Order::where('user_id', $user->id)
            ->with(['items'])
            ->latest()
            ->take(5)
            ->get();

        $notifications = $user->notifications()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'activeOrders',
            'pendingPaymentsCount',
            'completedOrdersCount',
            'recentOrders',
            'notifications'
        ));
    }
}

