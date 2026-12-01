<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(): View
    {
        $cart = Cart::query()
            ->where('user_id', auth()->id())
            ->with('items.product')
            ->firstOrFail();

        abort_if($cart->items->isEmpty(), 422, 'Keranjang masih kosong.');

        return view('member.checkout.index', [
            'cart' => $cart,
            'total' => $this->total($cart),
            'bank' => [
                'name' => SiteSetting::where('key', 'bank_name')->value('value'),
                'number' => SiteSetting::where('key', 'bank_account_number')->value('value'),
                'account' => SiteSetting::where('key', 'bank_account_name')->value('value'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($data): Order {
            $cart = Cart::query()
                ->where('user_id', auth()->id())
                ->with('items.product')
                ->firstOrFail();

            $items = $cart->items;
            abort_if($items->isEmpty(), 422, 'Keranjang masih kosong.');

            $total = 0;

            foreach ($items as $item) {
                $product = $item->product;
                abort_if(! $product instanceof Product || ! $product->is_active, 422, 'Sebagian produk tidak tersedia.');
                abort_if($product->stock < $item->quantity, 422, 'Stok '.$product->name.' berubah. Silakan perbarui keranjang.');
                $total += $product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $this->orderNumber(),
                'status' => 'PENDING_PAYMENT',
                'total' => $total,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'name_snapshot' => $item->product->name,
                    'price_snapshot' => $item->product->price,
                    'quantity' => $item->quantity,
                    'custom_data' => $item->custom_data,
                ]);
            }

            // TODO(keputusan #4): stok belum dikurangi/direservasi sampai
            // pemilik bisnis memilih: saat order dibuat atau saat pembayaran diverifikasi.
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('member.orders.show', $order)->with('status', 'Order berhasil dibuat. Selesaikan pembayaran melalui transfer.');
    }

    private function total(Cart $cart): int
    {
        return (int) $cart->items->sum(fn ($item): int => ($item->product?->price ?? 0) * $item->quantity);
    }

    private function orderNumber(): string
    {
        return 'TOUCH-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}
