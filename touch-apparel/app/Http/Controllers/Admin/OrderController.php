<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    /**
     * Modul pesanan bergantung pada area belanja member (Phase 4).
     * Halaman ini sengaja menampilkan kondisi kosong yang jujur,
     * bukan angka atau data contoh.
     */
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => collect(),
        ]);
    }
}
