<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index(): View
    {
        return view('admin.social-media.index', [
            'items' => SocialMedia::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-media.form', ['item' => new SocialMedia()]);
    }

    public function store(Request $request): RedirectResponse
    {
        SocialMedia::create($this->validateData($request));

        return redirect()->route('admin.social-media.index')->with('status', 'Konten media sosial ditambahkan.');
    }

    public function edit(SocialMedia $socialMedium): View
    {
        return view('admin.social-media.form', ['item' => $socialMedium]);
    }

    public function update(Request $request, SocialMedia $socialMedium): RedirectResponse
    {
        $socialMedium->update($this->validateData($request));

        return redirect()->route('admin.social-media.index')->with('status', 'Konten media sosial diperbarui.');
    }

    public function destroy(SocialMedia $socialMedium): RedirectResponse
    {
        $socialMedium->delete();

        return redirect()->route('admin.social-media.index')->with('status', 'Konten media sosial dihapus.');
    }

    /** @return array<string, mixed> */
    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'platform' => ['required', 'string', 'max:50'],
            'url' => ['required', 'url', 'max:255'],
            'image_path' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:150'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_video'] = $request->boolean('is_video');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
