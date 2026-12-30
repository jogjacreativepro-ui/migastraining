<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use App\Services\SiteSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingsAdminController extends BaseAdminController
{
    public function edit(SiteSettingsService $settings): View
    {
        $lastSetting = SiteSetting::query()
            ->with('updater')
            ->latest('updated_at')
            ->first();

        return $this->renderAdmin('settings', 'Pengaturan Website', [
            'settings' => $settings->all(),
            'lastUpdatedAt' => $lastSetting?->updated_at,
            'lastUpdatedBy' => $lastSetting?->updater?->name,
        ]);
    }

    public function update(Request $request, SiteSettingsService $settings): RedirectResponse
    {
        $validated = $request->validate([
            'company' => ['required', 'string', 'max:180'],
            'brand' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'whatsapp_display' => ['required', 'string', 'max:60'],
            'whatsapp_url' => ['nullable', 'url:https', 'max:255'],
            'city' => ['required', 'string', 'max:140'],
            'studio_address' => ['required', 'string', 'max:600'],
            'maps_query' => ['nullable', 'string', 'max:400'],
            'maps_embed_url' => ['nullable', 'url:https', 'max:800'],
            'maps_embed_satellite_url' => ['nullable', 'url:https', 'max:800'],
            'maps_directions_url' => ['nullable', 'url:https', 'max:800'],
        ], [
            'company.required' => 'Nama perusahaan wajib diisi.',
            'brand.required' => 'Nama brand wajib diisi.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email admin tidak valid.',
            'whatsapp_display.required' => 'Nomor WhatsApp wajib diisi.',
            'city.required' => 'Kota/wilayah wajib diisi.',
            'studio_address.required' => 'Alamat lengkap wajib diisi.',
            'whatsapp_url.url' => 'Tautan WhatsApp harus diawali https://.',
            'maps_embed_url.url' => 'URL embed peta harus diawali https://.',
            'maps_embed_satellite_url.url' => 'URL embed satelit harus diawali https://.',
            'maps_directions_url.url' => 'URL petunjuk arah harus diawali https://.',
        ]);

        $settings->update($request->user(), $validated);

        return back()->with('admin_flash', 'Pengaturan website berhasil disimpan dan langsung aktif di seluruh halaman.');
    }

    public function reset(Request $request, SiteSettingsService $settings): RedirectResponse
    {
        $settings->reset($request->user());

        return back()->with('admin_flash', 'Pengaturan website dikembalikan ke konfigurasi bawaan.');
    }
}
