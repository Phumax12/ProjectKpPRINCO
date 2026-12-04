<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(
        protected StockManagerService $stockManager
    ) {}

    /**
     * Generate unique, readable order number.
     */
    public function generateOrderNumber(): string
    {
        $datePrefix = date('Ymd');
        $randomSuffix = strtoupper(bin2hex(random_bytes(2)));
        $countToday = Order::whereDate('created_at', today())->count() + 1;
        $orderNum = sprintf('ORD-%s-%04d-%s', $datePrefix, $countToday, $randomSuffix);

        while (Order::where('order_number', $orderNum)->exists()) {
            $randomSuffix = strtoupper(bin2hex(random_bytes(2)));
            $orderNum = sprintf('ORD-%s-%04d-%s', $datePrefix, $countToday, $randomSuffix);
        }

        return $orderNum;
    }

    /**
     * Transition order to 'diproses'.
     * Enforces:
     * 1. Valid current status ('menunggu')
     * 2. Payment verification requirement if configured
     * 3. Stock sufficiency and atomic stock deduction
     */
    public function transitionToProcessing(Order $order, User $actor): void
    {
        if ($order->status !== 'menunggu') {
            throw new RuntimeException("Status pesanan tidak valid untuk diproses. Status saat ini: {$order->status_label}.");
        }

        // Check payment policy
        $requirePayment = config('printco.require_payment_verified_before_process', true);
        if ($requirePayment && $order->payment_status !== 'terverifikasi') {
            throw new RuntimeException('Pesanan belum dapat diproses karena pembayaran belum diverifikasi.');
        }

        DB::transaction(function () use ($order, $actor) {
            // Deduct stock (will throw RuntimeException with specific shortage message if not enough stock)
            $this->stockManager->deductStockForOrder($order, $actor->id);

            $order->update([
                'status' => 'diproses',
                'processed_at' => now(),
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pesanan Sedang Diproses',
                'message' => "Pesanan #{$order->order_number} sedang dikerjakan oleh tim percetakan.",
                'link' => route('customer.orders.show', $order),
            ]);

            // Activity Log
            ActivityLog::log(
                $actor->id,
                'update_status',
                Order::class,
                $order->id,
                [
                    'old_status' => 'menunggu',
                    'new_status' => 'diproses',
                    'order_number' => $order->order_number,
                ]
            );
        });
    }

    /**
     * Transition order to 'selesai'.
     */
    public function transitionToCompleted(Order $order, User $actor): void
    {
        if ($order->status !== 'diproses') {
            throw new RuntimeException("Pesanan hanya dapat diselesaikan jika sedang dalam status Diproses. Status saat ini: {$order->status_label}.");
        }

        DB::transaction(function () use ($order, $actor) {
            $order->update([
                'status' => 'selesai',
                'completed_at' => now(),
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pesanan Selesai!',
                'message' => "Pesanan #{$order->order_number} telah selesai dicetak dan siap diambil.",
                'link' => route('customer.orders.show', $order),
            ]);

            // Activity Log
            ActivityLog::log(
                $actor->id,
                'update_status',
                Order::class,
                $order->id,
                [
                    'old_status' => 'diproses',
                    'new_status' => 'selesai',
                    'order_number' => $order->order_number,
                ]
            );
        });
    }

    /**
     * Transition order to 'diambil'.
     */
    public function transitionToPickedUp(Order $order, User $actor): void
    {
        if ($order->status !== 'selesai') {
            throw new RuntimeException("Pesanan hanya dapat diserahkan jika sudah dalam status Selesai. Status saat ini: {$order->status_label}.");
        }

        DB::transaction(function () use ($order, $actor) {
            $order->update([
                'status' => 'diambil',
                'picked_up_at' => now(),
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pesanan Telah Diambil',
                'message' => "Terima kasih! Pesanan #{$order->order_number} telah diserahkan dan selesai.",
                'link' => route('customer.orders.show', $order),
            ]);

            // Activity Log
            ActivityLog::log(
                $actor->id,
                'update_status',
                Order::class,
                $order->id,
                [
                    'old_status' => 'selesai',
                    'new_status' => 'diambil',
                    'order_number' => $order->order_number,
                ]
            );
        });
    }

    /**
     * Cancel order safely with audit trail.
     */
    public function cancelOrder(Order $order, User $actor, string $reason, array $stockToRestore = []): void
    {
        if ($order->status === 'diambil') {
            throw new RuntimeException('Pesanan yang sudah diambil tidak dapat dibatalkan melalui alur normal.');
        }

        if ($order->status === 'batal') {
            throw new RuntimeException('Pesanan sudah dibatalkan sebelumnya.');
        }

        // Once processed or completed, cancellation strictly requires admin permission
        if (in_array($order->status, ['diproses', 'selesai'], true) && !$actor->isAdmin()) {
            throw new RuntimeException('Pembatalan pesanan yang telah diproses memerlukan persetujuan Admin.');
        }

        DB::transaction(function () use ($order, $actor, $reason, $stockToRestore) {
            $oldStatus = $order->status;

            // If stock was already deducted and stock to restore is specified, restore it
            if (!empty($stockToRestore)) {
                $this->stockManager->restoreStock($order, $stockToRestore, $actor->id, $reason);
            }

            $order->update([
                'status' => 'batal',
                'cancelled_at' => now(),
                'cancelled_reason' => $reason,
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pesanan Dibatalkan',
                'message' => "Pesanan #{$order->order_number} telah dibatalkan. Alasan: {$reason}",
                'link' => route('customer.orders.show', $order),
            ]);

            // Activity Log
            ActivityLog::log(
                $actor->id,
                'cancel_order',
                Order::class,
                $order->id,
                [
                    'old_status' => $oldStatus,
                    'new_status' => 'batal',
                    'reason' => $reason,
                    'restored_items_count' => count($stockToRestore),
                ]
            );
        });
    }
}

