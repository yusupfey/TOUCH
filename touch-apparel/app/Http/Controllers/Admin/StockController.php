<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(): View
    {
        return view('admin.stock.index', [
            'products' => Product::query()
                ->with('category')
                ->orderBy('stock')
                ->get(),
            'movements' => StockMovement::query()
                ->with(['product', 'user'])
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }

    public function adjust(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request): void {
            $product = Product::query()
                ->whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $before = $product->stock;
            $delta = $data['type'] === 'out' ? -$data['quantity'] : $data['quantity'];
            $after = $before + $delta;

            abort_if($after < 0, 422, 'Stok tidak boleh menjadi negatif.');

            $product->update(['stock' => $after]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $delta,
                'stock_before' => $before,
                'stock_after' => $after,
                'reason' => $data['reason'],
            ]);
        });

        return back()->with('status', 'Perubahan stok berhasil dicatat.');
    }
}
