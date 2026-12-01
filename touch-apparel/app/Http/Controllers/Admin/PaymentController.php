<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class PaymentController extends Controller
{
    /**
     * Antrean verifikasi pembayaran tersedia setelah modul pembayaran manual
     * dan upload bukti transfer dibangun (Phase 5).
     */
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => collect(),
        ]);
    }
}
