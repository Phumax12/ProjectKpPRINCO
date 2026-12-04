<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\OrderFile;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the order.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin() || $user->isEmployee()) {
            return true;
        }

        return $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can download a file attached to the order.
     */
    public function downloadFile(User $user, Order $order, OrderFile $file): bool
    {
        if ($file->order_id !== $order->id) {
            return false;
        }

        if ($user->isAdmin() || $user->isEmployee()) {
            return true;
        }

        return $user->id === $order->user_id;
    }

    /**
     * Determine whether the user can upload a payment proof for the order.
     */
    public function uploadPaymentProof(User $user, Order $order): bool
    {
        if ($user->id !== $order->user_id) {
            return false;
        }

        return $order->status !== 'batal' && $order->payment_status !== 'terverifikasi';
    }

    /**
     * Determine whether the user can verify payment proofs.
     */
    public function verifyPayment(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    /**
     * Determine whether the user can update the order status.
     */
    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    /**
     * Determine whether the user can cancel the order.
     */
    public function cancel(User $user, Order $order): bool
    {
        if ($order->status === 'diambil' || $order->status === 'batal') {
            return false;
        }

        // If status is menunggu, customer (owner) or staff can cancel
        if ($order->status === 'menunggu') {
            return $user->id === $order->user_id || $user->isAdmin() || $user->isEmployee();
        }

        // Once processed or completed, cancellation strictly requires admin permission
        return $user->isAdmin();
    }
}

