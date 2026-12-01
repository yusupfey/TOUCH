<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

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
            'order' => $order->load('items'),
            'bank' => [
                'name' => SiteSetting::where('key', 'bank_name')->value('value'),
                'number' => SiteSetting::where('key', 'bank_account_number')->value('value'),
                'account' => SiteSetting::where('key', 'bank_account_name')->value('value'),
            ],
        ]);
    }
}
