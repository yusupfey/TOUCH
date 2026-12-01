<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /** Slot kustomisasi yang tersedia untuk produk konveksi. */
    private const CUSTOM_SLOTS = [
        'back_number' => ['label' => 'Nomor punggung', 'position' => 'Punggung', 'fixed' => true],
        'back_name' => ['label' => 'Nama punggung', 'position' => 'Punggung', 'fixed' => true],
        'back_text' => ['label' => 'Teks punggung', 'position' => 'Punggung', 'fixed' => false],
        'back_image' => ['label' => 'Gambar punggung', 'position' => 'Punggung', 'fixed' => false],
        'chest_right' => ['label' => 'Logo dada kanan', 'position' => 'Dada kanan', 'fixed' => false],
        'chest_left' => ['label' => 'Logo dada kiri', 'position' => 'Dada kiri', 'fixed' => false],
        'chest_center' => ['label' => 'Logo dada tengah', 'position' => 'Dada tengah', 'fixed' => false],
        'sleeve_right' => ['label' => 'Logo lengan kanan', 'position' => 'Lengan kanan', 'fixed' => false],
        'sleeve_left' => ['label' => 'Logo lengan kiri', 'position' => 'Lengan kiri', 'fixed' => false],
        'front_sponsor' => ['label' => 'Teks sponsor depan', 'position' => 'Depan', 'fixed' => false],
    ];

    public function index(): View
    {
        return view('admin.products.index', [
            'categories' => Category::orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'slots' => self::CUSTOM_SLOTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image_path'] = $this->storeImage($request) ?? '/images/products/product-01.svg';

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
            'slots' => self::CUSTOM_SLOTS,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($image = $this->storeImage($request)) {
            $data['image_path'] = $image;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    /**
     * Produk yang pernah dipakai order sebaiknya dinonaktifkan, bukan dihapus.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->update(['is_active' => false]);

        return redirect()->route('admin.products.index')->with('status', 'Produk dinonaktifkan (diarsipkan).');
    }

    /** @return array<string, mixed> */
    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:30'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews_count' => ['nullable', 'integer', 'min:0'],
            'best_seller_rank' => ['nullable', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sizes' => ['nullable', 'string', 'max:500'],
            'custom' => ['sometimes', 'array'],
            'custom.*.enabled' => ['sometimes', 'boolean'],
            'custom.*.kind' => ['sometimes', 'in:text,image'],
            'custom.*.count' => ['sometimes', 'integer', 'min:0', 'max:10'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['reviews_count'] = (int) ($data['reviews_count'] ?? 0);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['best_seller_rank'] = $request->filled('best_seller_rank')
            ? (int) $data['best_seller_rank']
            : null;

        $data['sizes'] = $this->parseSizes($data['sizes'] ?? null);
        $data['customization'] = $this->buildCustomization($request);
        unset($data['custom']);

        return $data;
    }

    /** @return array<int, string> */
    private function parseSizes(?string $sizes): array
    {
        if (! $sizes) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $sizes))));
    }

    /** @return array<string, array<string, mixed>> */
    private function buildCustomization(Request $request): array
    {
        $result = [];
        $input = $request->input('custom', []);

        foreach (self::CUSTOM_SLOTS as $key => $slot) {
            $value = $input[$key] ?? [];
            $enabled = ! empty($value['enabled']);

            if (! $enabled) {
                continue;
            }

            $result[$key] = [
                'enabled' => true,
                'label' => $slot['label'],
                'position' => $slot['position'],
                'kind' => $slot['fixed'] ? 'text' : ($value['kind'] ?? 'text'),
                'count' => $slot['fixed'] ? 1 : max(1, min(10, (int) ($value['count'] ?? 1))),
            ];
        }

        return $result;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return '/storage/'.$request->file('image')->store('products', 'public');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
