<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageSection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /** @var array<string, string> */
    private const LABELS = [
        'brand_banner' => 'Brand banner / Hero',
        'campaign' => 'Campaign card',
        'about' => 'Tentang brand',
        'editorial' => 'Editorial / Brand story',
        'promo' => 'Promo banner',
        'ceo' => 'Pesan brand',
        'brands' => 'Logo brand',
    ];

    public function index(): View
    {
        $sections = LandingPageSection::query()->orderBy('sort_order')->get();

        return view('admin.landing-page.index', [
            'sections' => $sections,
            'labels' => self::LABELS,
        ]);
    }

    public function edit(string $key): View
    {
        abort_if(! array_key_exists($key, self::LABELS), 404);

        $section = LandingPageSection::query()->where('key', $key)->firstOrFail();

        return view('admin.landing-page.edit', [
            'section' => $section,
            'label' => self::LABELS[$key],
        ]);
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        abort_if(! array_key_exists($key, self::LABELS), 404);

        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:150'],
            'highlight' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'value_1_title' => ['nullable', 'string', 'max:100'],
            'value_1_body' => ['nullable', 'string', 'max:300'],
            'value_2_title' => ['nullable', 'string', 'max:100'],
            'value_2_body' => ['nullable', 'string', 'max:300'],
            'item_count' => ['nullable', 'integer', 'min:0'],
            'item_label' => ['nullable', 'string', 'max:100'],
            'person_name' => ['nullable', 'string', 'max:100'],
            'person_role' => ['nullable', 'string', 'max:100'],
            'items' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $section = LandingPageSection::query()->where('key', $key)->firstOrFail();
        $data = $section->data ?? [];

        switch ($key) {
            case 'campaign':
                $data['items'] = (int) ($validated['item_count'] ?? 0);
                $data['label'] = $validated['item_label'] ?? null;
                break;
            case 'editorial':
                $data['values'] = [
                    ['title' => $validated['value_1_title'] ?? '', 'body' => $validated['value_1_body'] ?? ''],
                    ['title' => $validated['value_2_title'] ?? '', 'body' => $validated['value_2_body'] ?? ''],
                ];
                break;
            case 'ceo':
                $data['name'] = $validated['person_name'] ?? null;
                $data['role'] = $validated['person_role'] ?? null;
                break;
            case 'brands':
                $data['items'] = array_values(array_filter(array_map('trim', explode(',', $validated['items'] ?? ''))));
                break;
        }

        $section->update([
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'] ?? null,
            'highlight' => $validated['highlight'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $validated['image_path'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'data' => $data,
        ]);

        return redirect()->route('admin.landing-page.index')->with('status', 'Konten berhasil disimpan.');
    }
}
