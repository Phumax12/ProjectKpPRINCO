<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // 1. Transaction Overview in Period (excluding 'batal' from final sales)
        $ordersQuery = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $totalOrdersCount = (clone $ordersQuery)->count();
        $completedOrdersCount = (clone $ordersQuery)->whereIn('status', ['selesai', 'diambil'])->count();
        $cancelledOrdersCount = (clone $ordersQuery)->where('status', 'batal')->count();

        // Total nilai terverifikasi (dana riil masuk)
        $verifiedRevenue = (float) (clone $ordersQuery)
            ->where('payment_status', 'terverifikasi')
            ->where('status', '!=', 'batal')
            ->sum('total_price');

        // Total nilai menunggu verifikasi
        $pendingVerificationRevenue = (float) (clone $ordersQuery)
            ->where('payment_status', 'menunggu_verifikasi')
            ->where('status', '!=', 'batal')
            ->sum('total_price');

        // Total nilai pesanan belum dibayar
        $unpaidRevenue = (float) (clone $ordersQuery)
            ->where('payment_status', 'belum_dibayar')
            ->where('status', '!=', 'batal')
            ->sum('total_price');

        // 2. Daily Sales Trend (Real Database Data)
        $dailySales = Order::select(
                DB::raw('DATE(created_at) as order_date'),
                DB::raw('COUNT(id) as total_orders'),
                DB::raw("SUM(CASE WHEN payment_status = 'terverifikasi' AND status != 'batal' THEN total_price ELSE 0 END) as daily_revenue")
            )
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('order_date', 'asc')
            ->get();

        // 3. Top Selling Services (by order items quantity)
        $topServices = OrderItem::select(
                'service_name_snapshot',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_amount')
            )
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate)
                    ->where('status', '!=', 'batal');
            })
            ->groupBy('service_name_snapshot')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // 4. Inventory Stock Movements summary in Period
        $movementStats = [
            'in' => (float) InventoryMovement::whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate)->where('type', 'in')->sum('quantity'),
            'out' => (float) InventoryMovement::whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate)->where('type', 'out')->sum('quantity'),
            'adjustments' => InventoryMovement::whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate)->where('type', 'adjustment')->count(),
        ];

        // 5. Critical Low Stock Items
        $lowStockItems = InventoryItem::whereColumn('current_stock', '<=', 'min_stock')
            ->where('is_active', true)
            ->get();

        // 6. Employee Activity Count in Period
        $employeeActivities = ActivityLog::select(
                'user_id',
                DB::raw('COUNT(id) as total_actions')
            )
            ->with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'employee');
            })
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->groupBy('user_id')
            ->get();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalOrdersCount',
            'completedOrdersCount',
            'cancelledOrdersCount',
            'verifiedRevenue',
            'pendingVerificationRevenue',
            'unpaidRevenue',
            'dailySales',
            'topServices',
            'movementStats',
            'lowStockItems',
            'employeeActivities'
        ));
    }
}

