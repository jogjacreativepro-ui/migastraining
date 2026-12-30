<?php

namespace App\Http\Controllers\Admin;

use App\Services\HomeContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeContentAdminController extends BaseAdminController
{
    /**
     * Metadata for each editable homepage section tab.
     *
     * @var array<string, array{label: string, anchor: string, icon: string, summary: string}>
     */
    private const SECTION_TABS = [
        'catalog' => [
            'label' => 'Katalog Pelatihan',
            'anchor' => '#programs',
            'icon' => 'book-open',
            'summary' => 'Judul section katalog dan pengaturan gulir otomatis (auto-scroll) carousel program.',
        ],
        'approach' => [
            'label' => 'Pendekatan Pembelajaran',
            'anchor' => '#approach',
            'icon' => 'layers',
            'summary' => 'Judul, keterangan 3 angka statistik real-time, dan 3 baris pendekatan pembelajaran.',
        ],
        'inhouse' => [
            'label' => 'Untuk Perusahaan',
            'anchor' => '#inhouse',
            'icon' => 'building-2',
            'summary' => 'Teks section pelatihan In-House dan 3 langkah penyesuaian program perusahaan.',
        ],
        'instructors' => [
            'label' => 'Instruktur & Praktisi',
            'anchor' => '#instructors',
            'icon' => 'users',
            'summary' => 'Pengantar section instruktur tanpa foto dan 4 poin standar pengajar di beranda.',
        ],
        'experience' => [
            'label' => 'Pengalaman Peserta',
            'anchor' => '#experience',
            'icon' => 'award',
            'summary' => 'Headline hook utama, 3 panel melebar (Expanding Blades), dan ajakan CTA penutup.',
        ],
        'contact' => [
            'label' => 'Informasi Kontak',
            'anchor' => '#location',
            'icon' => 'map-pin',
            'summary' => 'Teks pengantar section kontak, label tombol chat WhatsApp tanpa nomor, dan keterangan kartu.',
        ],
    ];

    public function edit(Request $request, HomeContentService $homeContent): View
    {
        $requestedTab = (string) $request->query('tab', 'approach');
        $activeTab = array_key_exists($requestedTab, self::SECTION_TABS) ? $requestedTab : 'approach';

        return $this->renderAdmin('home-content', 'Konten Beranda', [
            'tabs' => self::SECTION_TABS,
            'activeTab' => $activeTab,
            'content' => $homeContent->all(),
            'sectionMeta' => $homeContent->sectionMeta(),
            'pillarIcons' => HomeContentService::ALLOWED_PILLAR_ICONS,
        ]);
    }

    public function update(Request $request, string $section, HomeContentService $homeContent): RedirectResponse
    {
        abort_unless(in_array($section, HomeContentService::SECTIONS, true), 404);

        $validated = $this->validateSection($request, $section);
        $homeContent->updateSection($request->user(), $section, $validated);

        $label = self::SECTION_TABS[$section]['label'] ?? $section;

        return redirect()
            ->route('admin.home-content.edit', ['tab' => $section])
            ->with('admin_flash', "Konten section {$label} berhasil diperbarui dan langsung tampil di beranda.");
    }

    public function reset(Request $request, string $section, HomeContentService $homeContent): RedirectResponse
    {
        abort_unless(in_array($section, HomeContentService::SECTIONS, true), 404);

        $homeContent->resetSection($request->user(), $section);

        $label = self::SECTION_TABS[$section]['label'] ?? $section;

        return redirect()
            ->route('admin.home-content.edit', ['tab' => $section])
            ->with('admin_flash', "Konten section {$label} dikembalikan ke teks bawaan.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSection(Request $request, string $section): array
    {
        return match ($section) {
            'catalog' => [
                ...$request->validate([
                    'eyebrow' => ['required', 'string', 'max:80'],
                    'title' => ['required', 'string', 'max:180'],
                    'cta_label' => ['required', 'string', 'max:80'],
                    'autoplay_interval' => ['required', 'integer', 'min:1500', 'max:15000'],
                ]),
                'autoplay' => $request->boolean('autoplay'),
            ],
            'approach' => $request->validate([
                'eyebrow' => ['required', 'string', 'max:80'],
                'title_line_1' => ['required', 'string', 'max:120'],
                'title_line_2' => ['required', 'string', 'max:120'],
                'lead' => ['required', 'string', 'max:400'],
                'stats' => ['required', 'array', 'size:3'],
                'stats.*.label' => ['required', 'string', 'max:80'],
                'stats.*.note' => ['required', 'string', 'max:160'],
                'rows' => ['required', 'array', 'size:3'],
                'rows.*.title' => ['required', 'string', 'max:100'],
                'rows.*.desc' => ['required', 'string', 'max:300'],
                'footer_note' => ['required', 'string', 'max:200'],
                'cta_label' => ['required', 'string', 'max:80'],
            ]),
            'inhouse' => $request->validate([
                'eyebrow' => ['required', 'string', 'max:80'],
                'title' => ['required', 'string', 'max:180'],
                'lead' => ['required', 'string', 'max:500'],
                'steps' => ['required', 'array', 'size:3'],
                'steps.*.title' => ['required', 'string', 'max:120'],
                'steps.*.desc' => ['required', 'string', 'max:300'],
                'primary_cta' => ['required', 'string', 'max:80'],
                'secondary_cta' => ['required', 'string', 'max:80'],
            ]),
            'instructors' => $request->validate([
                'eyebrow' => ['required', 'string', 'max:80'],
                'title' => ['required', 'string', 'max:180'],
                'lead' => ['required', 'string', 'max:450'],
                'primary_cta' => ['required', 'string', 'max:80'],
                'secondary_cta_published' => ['required', 'string', 'max:80'],
                'secondary_cta_empty' => ['required', 'string', 'max:80'],
                'pillars' => ['required', 'array', 'size:4'],
                'pillars.*.icon' => ['required', 'string', Rule::in(HomeContentService::ALLOWED_PILLAR_ICONS)],
                'pillars.*.title' => ['required', 'string', 'max:100'],
                'pillars.*.desc' => ['required', 'string', 'max:260'],
                'footer_note_published' => ['required', 'string', 'max:260'],
                'footer_note_empty' => ['required', 'string', 'max:260'],
            ]),
            'experience' => $request->validate([
                'eyebrow' => ['required', 'string', 'max:80'],
                'empty_title_1' => ['required', 'string', 'max:100'],
                'empty_title_2' => ['required', 'string', 'max:100'],
                'empty_subtitle' => ['required', 'string', 'max:350'],
                'published_title_1' => ['required', 'string', 'max:100'],
                'published_title_2' => ['required', 'string', 'max:100'],
                'published_subtitle' => ['required', 'string', 'max:350'],
                'blades' => ['required', 'array', 'size:3'],
                'blades.*.tag' => ['required', 'string', 'max:80'],
                'blades.*.short_title' => ['required', 'string', 'max:80'],
                'blades.*.short_meta' => ['required', 'string', 'max:100'],
                'blades.*.headline' => ['required', 'string', 'max:160'],
                'blades.*.body' => ['required', 'string', 'max:500'],
                'blades.*.points' => ['required', 'array', 'size:2'],
                'blades.*.points.*.title' => ['required', 'string', 'max:80'],
                'blades.*.points.*.desc' => ['required', 'string', 'max:220'],
                'hook_prompt' => ['required', 'string', 'max:220'],
                'primary_cta' => ['required', 'string', 'max:80'],
                'secondary_cta' => ['required', 'string', 'max:80'],
            ]),
            'contact' => $request->validate([
                'eyebrow' => ['required', 'string', 'max:80'],
                'title' => ['required', 'string', 'max:160'],
                'lead' => ['required', 'string', 'max:350'],
                'whatsapp_label' => ['required', 'string', 'max:60'],
                'whatsapp_cta' => ['required', 'string', 'max:80'],
                'whatsapp_note' => ['required', 'string', 'max:180'],
                'email_label' => ['required', 'string', 'max:60'],
                'email_note' => ['required', 'string', 'max:180'],
                'address_label' => ['required', 'string', 'max:80'],
                'primary_cta' => ['required', 'string', 'max:80'],
                'secondary_cta' => ['required', 'string', 'max:80'],
                'directions_label' => ['required', 'string', 'max:60'],
            ]),
            default => abort(404),
        };
    }
}
