<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Order;
use App\Models\PaymentProof;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Request $request, Order $order): View|RedirectResponse
    {
        $user = $request->user();

        // Enforce IDOR
        if ($order->user_id !== $user->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($order->status === 'batal') {
            return redirect()->route('customer.orders.show', $order)->with('warning', 'Pesanan telah dibatalkan, pembayaran tidak dapat dilakukan.');
        }

        if ($order->payment_status === 'terverifikasi') {
            return redirect()->route('customer.orders.show', $order)->with('info', 'Pembayaran pesanan ini telah terverifikasi.');
        }

        $order->load(['paymentProofs']);

        $bankAccounts = config('printco.bank_accounts', []);
        $qrisInfo = config('printco.qris', []);

        return view('customer.payments.create', compact('order', 'bankAccounts', 'qrisInfo'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();

        if ($order->user_id !== $user->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        if ($order->status === 'batal') {
            return redirect()->route('customer.orders.show', $order)->with('error', 'Pesanan telah dibatalkan.');
        }

        $request->validate([
            'payment_method' => ['required', 'in:bank_transfer,qris'],
            'proof_file' => [
                'required',
                'file',
                'max:' . config('printco.max_file_size_kb', 20480),
                'mimes:jpg,jpeg,png,pdf',
            ],
        ], [
            'proof_file.max' => 'Ukuran berkas bukti pembayaran maksimal 20 MB.',
            'proof_file.mimes' => 'Bukti pembayaran harus berformat gambar (JPG, PNG) atau dokumen PDF.',
            'payment_method.required' => 'Pilih metode pembayaran yang digunakan.',
        ]);

        $file = $request->file('proof_file');

        DB::beginTransaction();
        try {
            $filename = sprintf('proof_%s_%s.%s', $order->order_number, Str::random(10), $file->getClientOriginalExtension());
            $storagePath = $file->storeAs('payment_proofs', $filename, 'private');

            $proof = PaymentProof::create([
                'order_id' => $order->id,
                'payment_method' => $request->payment_method,
                'file_path' => $storagePath,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'file_size' => $file->getSize(),
                'status' => 'menunggu_verifikasi',
            ]);

            $order->update([
                'payment_status' => 'menunggu_verifikasi',
                'payment_method' => $request->payment_method,
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Bukti Pembayaran Terkirim',
                'message' => "Bukti pembayaran pesanan #{$order->order_number} telah dikirim dan sedang menunggu pemeriksaan petugas.",
                'link' => route('customer.orders.show', $order),
            ]);

            ActivityLog::log($user->id, 'upload_payment_proof', PaymentProof::class, $proof->id, [
                'order_number' => $order->order_number,
                'method' => $request->payment_method,
            ]);

            DB::commit();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang dalam antrean verifikasi!');
        } catch (Exception $e) {
            DB::rollBack();
            if (isset($storagePath) && Storage::disk('private')->exists($storagePath)) {
                Storage::disk('private')->delete($storagePath);
            }

            return back()->withErrors(['error' => 'Gagal mengunggah bukti pembayaran: ' . $e->getMessage()]);
        }
    }
}

