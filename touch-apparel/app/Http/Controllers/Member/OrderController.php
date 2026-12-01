<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Support\OrderFulfillment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('member.orders.index', [
            'orders' => Order::query()
                ->where('user_id', auth()->id())
                ->latest()
                ->get(),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Order bukan milik Anda.');

        return view('member.orders.show', [
            'order' => $order->load('items', 'payment.latestProof', 'payment.proofs'),
            'bank' => [
                'name' => SiteSetting::where('key', 'bank_name')->value('value'),
                'number' => SiteSetting::where('key', 'bank_account_number')->value('value'),
                'account' => SiteSetting::where('key', 'bank_account_name')->value('value'),
            ],
        ]);
    }

    public function complete(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Order bukan milik Anda.');
        abort_unless(auth()->user()?->hasVerifiedEmail(), 403, 'Email Gmail belum terverifikasi.');

        OrderFulfillment::complete($order, auth()->id());

        return redirect()->route('member.orders.show', $order)
            ->with('status', 'Pesanan dinyatakan selesai. Terima kasih.');
    }
}
