<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'customer')
            ->with(['customerProfile'])
            ->withCount('orders')
            ->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhereHas('customerProfile', function ($pq) use ($term) {
                        $pq->where('phone', 'like', "%{$term}%");
                    });
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $customer->load('customerProfile');
        $orders = $customer->orders()->with(['items', 'latestPaymentProof'])->latest()->paginate(10);

        $totalSpent = $customer->orders()
            ->where('payment_status', 'terverifikasi')
            ->where('status', '!=', 'batal')
            ->sum('total_price');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent'));
    }
}

