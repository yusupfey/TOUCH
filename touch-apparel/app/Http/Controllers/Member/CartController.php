<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    private function cart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    public function index(): View
    {
        $cart = $this->cart()->load('items.product');

        return view('member.cart.index', [
            'cart' => $cart,
            'total' => $this->total($cart),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        // Ukuran berasal dari master produk (products.sizes), bukan hardcode.
        $sizes = $product->sizes ?? [];

        $data = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'size' => $sizes
                ? ['required', 'string', Rule::in($sizes)]
                : ['nullable', 'string', 'max:50'],
        ], [
            'size.required' => 'Pilih ukuran produk terlebih dahulu.',
            'size.in' => 'Ukuran tidak tersedia untuk produk ini.',
        ]);

        abort_if(! $product->is_active || $product->stock <= 0, 422, 'Produk tidak tersedia.');

        $size = $sizes ? $data['size'] : null;

        $cart = $this->cart();

        // Satu baris per kombinasi produk + ukuran. Baris kustom (dari
        // product customizer) tidak digabung dengan baris katalog biasa.
        $item = $cart->items
            ->where('product_id', $product->id)
            ->first(fn (CartItem $row): bool => ($row->custom_data['size'] ?? null) === $size
                && ! isset($row->custom_data['values']));

        if (! $item) {
            $item = new CartItem([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 0,
            ]);

            if ($size !== null) {
                $item->custom_data = ['size' => $size];
            }
        }

        $quantity = $item->quantity + (int) ($data['quantity'] ?? 1);
        $item->quantity = min($quantity, $product->stock);
        $item->save();

        return redirect()->route('member.cart.index')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403, 'Item bukan milik Anda.');

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->update([
            'quantity' => min((int) $data['quantity'], $cartItem->product->stock),
        ]);

        return back()->with('status', 'Jumlah produk diperbarui.');
    }

    /**
     * Edit cepat per unit: ukuran dan nama punggung.
     * Field kustom lain tetap tampil sebagai ringkasan.
     */
    public function updateCustom(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403, 'Item bukan milik Anda.');

        $sizes = $cartItem->product->sizes ?? [];

        $data = $request->validate([
            'size' => $sizes
                ? ['required', 'string', Rule::in($sizes)]
                : ['nullable', 'string', 'max:50'],
            'back_name' => ['nullable', 'string', 'max:100'],
        ], [
            'size.in' => 'Ukuran tidak tersedia untuk produk ini.',
        ]);

        $custom = $cartItem->custom_data ?? [];

        if (! empty($data['size'])) {
            $custom['size'] = $data['size'];
        }

        if (array_key_exists('back_name', $data)) {
            $custom['values']['back_name'][0] = $data['back_name'];
        }

        $cartItem->update(['custom_data' => $custom]);

        return back()->with('status', 'Kustomisasi unit diperbarui.');
    }

    public function remove(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403, 'Item bukan milik Anda.');

        $cartItem->delete();

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }

    private function total(Cart $cart): int
    {
        return (int) $cart->items->sum(fn (CartItem $item): int => ($item->product?->price ?? 0) * $item->quantity);
    }
}
