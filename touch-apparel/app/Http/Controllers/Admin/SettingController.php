<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => SiteSetting::orderBy('id')->get(),
            'mail' => [
                'mailer' => config('mail.default'),
                'configured' => config('mail.default') !== 'log'
                    && filled(config('mail.mailers.smtp.username'))
                    && filled(config('mail.mailers.smtp.password')),
                'username' => config('mail.mailers.smtp.username'),
                'from' => config('mail.from.address'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            // Hanya key yang sudah terdaftar yang boleh diubah.
            SiteSetting::query()->where('key', $key)->update(['value' => $value]);
        }

        return back()->with('status', 'Pengaturan website disimpan.');
    }
}
