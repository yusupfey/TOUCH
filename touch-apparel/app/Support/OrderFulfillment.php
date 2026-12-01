<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\DB;

final class OrderFulfillment
{
    /**
     * Selesaikan pesanan yang sedang dalam pengiriman. Dipakai baik oleh
     * administrator maupun oleh pemilik order (member).
     */
    public static function complete(Order $order, int $userId): void
    {
        abort_unless($order->canComplete(), 409, 'Hanya pesanan dalam pengiriman yang dapat diselesaikan.');

        DB::transaction(function () use ($order, $userId): void {
            $fromStatus = $order->status;

            $order->update([
                'status' => Order::COMPLETED,
                'completed_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $userId,
                'from_status' => $fromStatus,
                'to_status' => Order::COMPLETED,
                'note' => 'Pesanan dinyatakan selesai.',
            ]);
        });
    }
}
