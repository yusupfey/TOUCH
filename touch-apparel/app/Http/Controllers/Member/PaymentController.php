<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentProof;
use App\Support\PaymentProofFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentController extends Controller
{
    private const PROOF_DISK = 'local';
    private const PROOF_DIRECTORY = 'payment-proofs';
    private const MAX_PROOF_SIZE_KB = 5120;

    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Order bukan milik Anda.');
        abort_unless(auth()->user()?->hasVerifiedEmail(), 403, 'Email Gmail belum terverifikasi.');
        abort_unless($order->canUploadProof(), 409, 'Bukti transfer tidak dapat diunggah pada status order ini.');

        $validated = $request->validate([
            'proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:'.self::MAX_PROOF_SIZE_KB,
            ],
        ], [
            'proof.required' => 'Pilih file bukti transfer terlebih dahulu.',
            'proof.mimes' => 'Format bukti harus JPG, PNG, WebP, atau PDF.',
            'proof.max' => 'Ukuran bukti maksimal 5 MB.',
        ]);

        /** @var \Illuminate\Http\UploadedFile $file */
        $file = $validated['proof'];
        $path = $file->store(self::PROOF_DIRECTORY, self::PROOF_DISK);

        try {
            DB::transaction(function () use ($order, $file, $path): void {
                $payment = Payment::firstOrCreate(
                    ['order_id' => $order->id],
                    ['amount' => $order->total, 'status' => Payment::UNPAID],
                );

                PaymentProof::create([
                    'payment_id' => $payment->id,
                    'uploaded_by' => auth()->id(),
                    'disk' => self::PROOF_DISK,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                    'size' => $file->getSize(),
                ]);

                $payment->update([
                    'status' => Payment::PROOF_UPLOADED,
                    'rejection_reason' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ]);

                $fromStatus = $order->status;
                $order->update(['status' => Order::WAITING_VERIFICATION]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'from_status' => $fromStatus,
                    'to_status' => Order::WAITING_VERIFICATION,
                    'note' => 'Bukti transfer diunggah member.',
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk(self::PROOF_DISK)->delete($path);

            throw $exception;
        }

        return redirect()->route('member.orders.show', $order)
            ->with('status', 'Bukti transfer berhasil diunggah. Menunggu verifikasi administrator.');
    }

    public function show(Order $order): StreamedResponse
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Order bukan milik Anda.');

        $proof = $order->payment?->latestProof;
        abort_unless($proof !== null, 404, 'Bukti transfer belum tersedia.');

        return PaymentProofFile::response($proof);
    }
}
