<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderFile;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class FileDownloadController extends Controller
{
    /**
     * Download customer order file.
     */
    public function downloadOrderFile(Request $request, Order $order, OrderFile $file): BinaryFileResponse|Response
    {
        $user = $request->user();

        // Validate file belongs to order
        if ($file->order_id !== $order->id) {
            abort(404, 'Berkas tidak ditemukan untuk pesanan ini.');
        }

        // Authorize: Admin, Employee, or Customer Owner
        if (!$user->isAdmin() && !$user->isEmployee() && $user->id !== $order->user_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh berkas ini.');
        }

        $disk = Storage::disk('private');

        if (!$disk->exists($file->storage_path)) {
            // Also check default local disk
            if (!Storage::disk('local')->exists($file->storage_path)) {
                abort(404, 'Berkas fisik tidak ditemukan di penyimpanan server.');
            }
            $fullPath = Storage::disk('local')->path($file->storage_path);
        } else {
            $fullPath = $disk->path($file->storage_path);
        }

        return response()->download($fullPath, $file->original_name);
    }

    /**
     * View or download payment proof.
     */
    public function downloadPaymentProof(Request $request, Order $order, PaymentProof $proof): BinaryFileResponse|Response
    {
        $user = $request->user();

        // Validate proof belongs to order
        if ($proof->order_id !== $order->id) {
            abort(404, 'Bukti pembayaran tidak ditemukan untuk pesanan ini.');
        }

        // Authorize: Admin, Employee, or Customer Owner
        if (!$user->isAdmin() && !$user->isEmployee() && $user->id !== $order->user_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat bukti pembayaran ini.');
        }

        $disk = Storage::disk('private');

        if (!$disk->exists($proof->file_path)) {
            if (!Storage::disk('local')->exists($proof->file_path)) {
                abort(404, 'Berkas bukti pembayaran tidak ditemukan di server.');
            }
            $fullPath = Storage::disk('local')->path($proof->file_path);
        } else {
            $fullPath = $disk->path($proof->file_path);
        }

        // If requested to inline view (for preview in verification screen)
        if ($request->query('view') === 'inline') {
            return response()->file($fullPath, [
                'Content-Type' => $proof->mime_type,
                'Content-Disposition' => 'inline; filename="' . addslashes($proof->original_name) . '"',
            ]);
        }

        return response()->download($fullPath, $proof->original_name);
    }
}

