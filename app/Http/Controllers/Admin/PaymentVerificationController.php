<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\PaymentProof;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'menunggu_verifikasi');

        $query = PaymentProof::with(['order.user', 'verifier'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $proofs = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('proofs', 'status'));
    }

    public function show(PaymentProof $proof): View
    {
        $proof->load(['order.user.customerProfile', 'verifier']);
        return view('admin.payments.show', compact('proof'));
    }

    public function approve(Request $request, PaymentProof $proof): RedirectResponse
    {
        $user = $request->user();

        DB::beginTransaction();
        try {
            $proof->update([
                'status' => 'terverifikasi',
                'verified_by' => $user->id,
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            $order = $proof->order;
            $order->update([
                'payment_status' => 'terverifikasi',
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pembayaran Terverifikasi!',
                'message' => "Pembayaran pesanan #{$order->order_number} telah disetujui dan diverifikasi oleh petugas.",
                'link' => route('customer.orders.show', $order),
            ]);

            ActivityLog::log($user->id, 'verify_payment', PaymentProof::class, $proof->id, [
                'order_number' => $order->order_number,
                'status' => 'terverifikasi',
            ]);

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', "Bukti pembayaran pesanan #{$order->order_number} berhasil disetujui.");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memverifikasi pembayaran: ' . $e->getMessage()]);
        }
    }

    public function reject(Request $request, PaymentProof $proof): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Wajib memberikan alasan penolakan bukti pembayaran.',
        ]);

        $user = $request->user();

        DB::beginTransaction();
        try {
            $proof->update([
                'status' => 'ditolak',
                'rejection_reason' => $request->rejection_reason,
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);

            $order = $proof->order;
            $order->update([
                'payment_status' => 'ditolak',
            ]);

            // Notify customer
            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Pembayaran Ditolak',
                'message' => "Bukti pembayaran pesanan #{$order->order_number} ditolak. Alasan: {$request->rejection_reason}. Silakan unggah bukti yang valid.",
                'link' => route('customer.payments.create', $order),
            ]);

            ActivityLog::log($user->id, 'reject_payment', PaymentProof::class, $proof->id, [
                'order_number' => $order->order_number,
                'status' => 'ditolak',
                'reason' => $request->rejection_reason,
            ]);

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', "Bukti pembayaran pesanan #{$order->order_number} telah ditolak.");
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menolak pembayaran: ' . $e->getMessage()]);
        }
    }
}

