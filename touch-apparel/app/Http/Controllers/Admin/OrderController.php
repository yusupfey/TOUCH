<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Support\OrderFulfillment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $status = $request->query('status');
        $status = is_string($status) ? $status : '';

        $orders = Order::query()
            ->with(['user', 'payment'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('order_number', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn ($query) => $query->where('email', 'like', '%'.$search.'%'));
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['user', 'items', 'payment.latestProof', 'statusHistories']),
        ]);
    }

    public function ship(Order $order, Request $request): RedirectResponse
    {
        abort_unless($order->canShip(), 409, 'Hanya pesanan dengan status PAID yang dapat dikirim.');

        $validated = $request->validate([
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        DB::transaction(function () use ($order, $validated): void {
            $fromStatus = $order->status;

            $order->update([
                'status' => Order::SHIPPED,
                'tracking_number' => $validated['tracking_number'],
                'shipped_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'from_status' => $fromStatus,
                'to_status' => Order::SHIPPED,
                'note' => 'No. resi: '.$validated['tracking_number'],
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('status', 'Pesanan ditandai dikirim dengan nomor resi '.$validated['tracking_number']);
    }

    public function complete(Order $order): RedirectResponse
    {
        OrderFulfillment::complete($order, auth()->id());

        return redirect()->route('admin.orders.show', $order)
            ->with('status', 'Pesanan dinyatakan selesai.');
    }
}
