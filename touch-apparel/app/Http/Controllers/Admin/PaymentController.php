<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Support\PaymentProofFile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) ? $status : '';

        $payments = Payment::query()
            ->with(['order.user', 'latestProof'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByRaw("case when status = 'PROOF_UPLOADED' then 0 else 1 end")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'status' => $status,
        ]);
    }

    public function show(Payment $payment): View
    {
        return view('admin.payments.show', [
            'payment' => $payment->load(['order.user', 'order.items', 'order.statusHistories', 'proofs', 'verifier']),
        ]);
    }

    public function proof(Payment $payment): StreamedResponse
    {
        $proof = $payment->latestProof;
        abort_unless($proof !== null, 404, 'Bukti transfer belum tersedia.');

        return PaymentProofFile::response($proof);
    }

    public function approve(Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === Payment::PROOF_UPLOADED, 409, 'Pembayaran ini sudah diproses atau tidak dapat diverifikasi.');

        DB::transaction(function () use ($payment): void {
            $payment->update([
                'status' => Payment::VERIFIED,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            $order = $payment->order;
            $fromStatus = $order->status;
            $order->update(['status' => Order::PAID]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'from_status' => $fromStatus,
                'to_status' => Order::PAID,
                'note' => 'Pembayaran diverifikasi administrator.',
            ]);

            // TODO(keputusan TBD #4): stok belum dikurangi sampai kebijakan
            // reservasi/pengurangan stok diputuskan pemilik bisnis.
        });

        return redirect()->route('admin.payments.show', $payment)
            ->with('status', 'Pembayaran disetujui. Order berstatus PAID.');
    }

    public function reject(Payment $payment, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        abort_unless($payment->status === Payment::PROOF_UPLOADED, 409, 'Pembayaran ini sudah diproses atau tidak dapat ditolak.');

        DB::transaction(function () use ($payment, $validated): void {
            $payment->update([
                'status' => Payment::REJECTED,
                'rejection_reason' => $validated['rejection_reason'],
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $order = $payment->order;
            $fromStatus = $order->status;
            $order->update(['status' => Order::REJECTED_PAYMENT]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'from_status' => $fromStatus,
                'to_status' => Order::REJECTED_PAYMENT,
                'note' => 'Bukti transfer ditolak: '.$validated['rejection_reason'],
            ]);
        });

        return redirect()->route('admin.payments.show', $payment)
            ->with('status', 'Bukti transfer ditolak. Member dapat mengunggah ulang.');
    }
}
