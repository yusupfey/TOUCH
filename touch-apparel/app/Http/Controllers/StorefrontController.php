<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LandingPageSection;
use App\Models\Product;
use App\Models\SocialMedia;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    /** @return array<int, array{name: string, slug: string}> */
    private function categoryOptions(): array
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['name', 'slug'])
            ->map(fn (Category $category): array => [
                'name' => $category->name,
                'slug' => $category->slug,
            ])
            ->all();
    }

    private function section(string $key): ?LandingPageSection
    {
        return LandingPageSection::query()
            ->where('key', $key)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Ubah baris section menjadi array yang dipakai komponen Blade.
     * Fallback dipakai jika seeder belum dijalankan.
     *
     * @param  array<string, mixed>  $fallback
     * @return array<string, mixed>
     */
    private function sectionData(string $key, array $fallback = []): array
    {
        $section = $this->section($key);

        if (! $section) {
            return $fallback;
        }

        $attributes = array_filter([
            'eyebrow' => $section->eyebrow,
            'title' => $section->title,
            'highlight' => $section->highlight,
            'description' => $section->description,
            'body' => $section->description,
            'image' => $section->image_path,
            'imageAlt' => $section->image_alt,
            'ctaLabel' => $section->cta_label,
            'ctaUrl' => $section->cta_url,
        ], fn ($value): bool => $value !== null && $value !== '');

        return array_merge($fallback, $attributes, $section->data ?? []);
    }

    /** @return array<string, mixed> */
    private function productData(Product $product): array
    {
        return [
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category?->name ?? 'Fashion',
            'priceValue' => $product->price,
            'price' => 'Rp '.number_format($product->price, 0, ',', '.'),
            'badge' => $product->badge,
            'rating' => $product->rating,
            'reviews' => $product->reviews_count,
            'image' => $product->image_path,
            'unavailable' => ! $product->is_active || $product->stock <= 0,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    private function featuredProducts(): array
    {
        return Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->orderBy('sort_order')
            ->limit(10)
            ->get()
            ->map(fn (Product $product): array => $this->productData($product))
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    private function bestSellers(): array
    {
        return Product::query()
            ->where('is_active', true)
            ->whereNotNull('best_seller_rank')
            ->with('category')
            ->orderBy('best_seller_rank')
            ->limit(10)
            ->get()
            ->map(fn (Product $product): array => $this->productData($product))
            ->all();
    }

    public function home(): View
    {
        return view('pages.home', [
            'title' => 'TOUCH — Fashion & Konveksi',
            'categories' => $this->categoryOptions(),

            'banner' => $this->sectionData('brand_banner', [
                'title' => 'Temukan gaya',
                'highlight' => 'terbaikmu.',
                'image' => '/images/hero/hero-fashion.svg',
            ]),
            'campaign' => $this->sectionData('campaign', [
                'title' => 'Koleksi Pilihan Musim Ini',
                'image' => '/images/campaigns/featured-collection.svg',
            ]),
            'about' => $this->sectionData('about', [
                'title' => 'Pakaian untuk keseharian yang lebih percaya diri.',
                'description' => 'TOUCH menghadirkan pilihan pakaian dengan potongan sederhana dan detail yang diperhatikan.',
                'image' => '/images/editorial/brand-story.svg',
            ]),

            'featuredProducts' => $this->featuredProducts(),
            'bestSellers' => $this->bestSellers(),

            'editorial' => $this->sectionData('editorial', [
                'title' => 'Dibuat dengan niat, dipakai dengan percaya diri.',
                'image' => '/images/editorial/brand-story.svg',
            ]),
            'promo' => $this->sectionData('promo', [
                'title' => 'Desain sesuai cerita Anda',
                'image' => '/images/banners/custom-design.svg',
            ]),

            'brands' => $this->sectionData('brands')['items'] ?? [],

            'social' => SocialMedia::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (SocialMedia $item): array => [
                    'platform' => $item->platform,
                    'url' => $item->url,
                    'image' => $item->image_path,
                    'caption' => $item->caption,
                    'video' => $item->is_video,
                ])
                ->all(),

            'testimonials' => Testimonial::query()
                ->where('status', 'approved')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Testimonial $item): array => [
                    'name' => $item->name,
                    'role' => $item->role,
                    'quote' => $item->quote,
                    'rating' => $item->rating,
                ])
                ->all(),

            'ceo' => $this->sectionData('ceo', [
                'title' => 'Pesan dari TOUCH',
                'image' => '/images/editorial/brand-story.svg',
            ]),
        ]);
    }

    public function products(Request $request): View
    {
        $category = $request->query('category');
        $category = is_string($category) ? $category : null;

        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $sort = $request->query('sort');
        $sort = is_string($sort) ? $sort : null;

        $query = Product::query()
            ->where('is_active', true)
            ->with('category');

        if ($category) {
            $query->whereHas('category', fn ($query) => $query->where('slug', $category));
        }

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->orderByDesc('id'),
            default => $query->orderBy('sort_order'),
        };

        // TODO Phase 2: ganti get() dengan paginate() bila katalog besar.
        $products = $query->get()
            ->map(fn (Product $product): array => $this->productData($product))
            ->all();

        return view('pages.products.index', [
            'title' => 'Semua Produk — TOUCH',
            'categories' => $this->categoryOptions(),
            'products' => $products,
            'activeCategory' => $category,
            'sort' => $sort,
            'search' => $search,
        ]);
    }

    public function product(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->first();

        abort_if(! $product, 404, 'Produk tidak ditemukan.');

        $related = Product::query()
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('category')
            ->orderBy('sort_order')
            ->limit(3)
            ->get()
            ->map(fn (Product $item): array => $this->productData($item))
            ->all();

        return view('pages.products.show', [
            'title' => $product->name.' — TOUCH',
            'product' => $this->productData($product),
            'productModel' => $product,
            'related' => $related,
        ]);
    }
}
