<?php

use App\Models\AuditLog;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SiteSettingsService;
use Database\Seeders\TrainingCatalogSeeder;

beforeEach(function () {
    $this->seed(TrainingCatalogSeeder::class);
});

it('routes guests to dedicated password-only admin login, blocks non-admins, and redirects admins to dashboard', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Masuk Administrator')
        ->assertDontSee('name="email"', false);

    User::create([
        'name' => 'Peserta Biasa',
        'email' => 'peserta@example.test',
        'password' => 'Testing-Portal-2026!',
        'role' => 'participant',
        'session_version' => 1,
        'is_active' => true,
    ]);

    // Participant password cannot log in to admin panel
    $this->post('/admin/login', [
        'password' => 'Testing-Portal-2026!',
    ])->assertSessionHasErrors('password');

    $admin = User::create([
        'name' => 'Admin Utama',
        'email' => 'admin.panel@example.test',
        'password' => 'adminJCP',
        'role' => 'admin',
        'session_version' => 1,
        'is_active' => true,
    ]);

    // Wrong password rejected
    $this->post('/admin/login', [
        'password' => 'salah-password',
    ])->assertSessionHasErrors('password');

    // Correct password-only admin login succeeds
    $this->post('/admin/login', [
        'password' => 'adminJCP',
    ])->assertRedirect('/admin');

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Inventaris Konten Website')
        ->assertSee('Pengaturan Website');

    $this->post('/logout', ['admin_logout' => '1'])->assertRedirect('/admin/login');

    // Logging in via standard /login as admin also goes straight to /admin
    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'adminJCP',
    ])->assertRedirect('/admin');
});

it('updates and resets dynamic website settings and reflects them on public pages', function () {
    $admin = User::create([
        'name' => 'Admin Pengaturan',
        'email' => 'admin.settings@example.test',
        'password' => 'Admin-Secret-2026!',
        'role' => 'admin',
        'session_version' => 1,
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->get('/admin/settings')
        ->assertOk()
        ->assertSee('Identitas & Saluran Kontak')
        ->assertSee('Alamat Kantor & Peta Google Maps');

    $this->actingAs($admin)
        ->put('/admin/settings', [
            'company' => 'PT MIGAS Excellence Indonesia',
            'brand' => 'MIGAS Training',
            'city' => 'Balikpapan, Indonesia',
            'email' => 'halo@migas-excellence.id',
            'whatsapp_display' => '+62 811-2233-4455',
            'whatsapp_url' => '',
            'studio_address' => 'Jl. Jenderal Sudirman No. 88, Balikpapan',
            'maps_query' => 'Jl. Jenderal Sudirman No. 88, Balikpapan',
            'maps_embed_url' => '',
            'maps_embed_satellite_url' => '',
            'maps_directions_url' => '',
        ])
        ->assertRedirect();

    expect(SiteSetting::where('key', 'company')->value('value'))->toBe('PT MIGAS Excellence Indonesia')
        ->and(config('migas.whatsapp_url'))->toBe('https://wa.me/6281122334455')
        ->and(config('migas.maps_embed_satellite_url'))->toContain('t=h&z=17&hl=id&output=embed')
        ->and(AuditLog::where('action', 'site.settings.updated')->exists())->toBeTrue();

    $this->get('/')
        ->assertOk()
        ->assertSee('PT MIGAS Excellence Indonesia')
        ->assertSee('Jl. Jenderal Sudirman No. 88, Balikpapan')
        ->assertSee('https://wa.me/6281122334455', false)
        ->assertSee('Mulai Chat WhatsApp')
        ->assertDontSee('+62 811-2233-4455');

    $this->get('/contact')
        ->assertOk()
        ->assertSee('halo@migas-excellence.id')
        ->assertDontSee('+62 811-2233-4455');

    $this->actingAs($admin)
        ->post('/admin/settings/reset')
        ->assertRedirect();

    expect(SiteSetting::whereIn('key', SiteSettingsService::MANAGED_KEYS)->count())->toBe(0)
        ->and(app(SiteSettingsService::class)->all()['company'])->toBe('PT Jogja Creative Production');
});

it('manages redesigned homepage sections from the admin CMS and reflects updates live on the homepage', function () {
    $admin = User::create([
        'name' => 'Admin CMS',
        'email' => 'admin.cms@example.test',
        'password' => 'Admin-Secret-2026!',
        'role' => 'admin',
        'session_version' => 1,
        'is_active' => true,
    ]);

    foreach (['catalog', 'approach', 'inhouse', 'instructors', 'experience', 'contact'] as $tab) {
        $this->actingAs($admin)
            ->get("/admin/home-content?tab={$tab}")
            ->assertOk()
            ->assertSee('Konten Beranda');
    }

    // Update catalog autoplay & title
    $this->actingAs($admin)
        ->put('/admin/home-content/catalog', [
            'eyebrow' => 'Katalog resmi',
            'title' => 'Kurikulum Teknis Industri Energi.',
            'cta_label' => 'Eksplor Semua Program',
            'autoplay' => '1',
            'autoplay_interval' => 4200,
        ])
        ->assertRedirect('/admin/home-content?tab=catalog');

    // Update experience blades centerpiece hook
    $this->actingAs($admin)
        ->put('/admin/home-content/experience', [
            'eyebrow' => 'Pengalaman peserta',
            'empty_title_1' => 'Belajar Nyata',
            'empty_title_2' => 'Dampak Terukur',
            'empty_subtitle' => 'Eksplorasi pengalaman belajar langsung bersama praktisi lapangan.',
            'published_title_1' => 'Suara Nyata dari',
            'published_title_2' => 'Ruang Kelas Industri',
            'published_subtitle' => 'Catatan resmi peserta pelatihan.',
            'blades' => [
                [
                    'tag' => 'Sesi Kelas',
                    'short_title' => 'Bedah Mesin',
                    'short_meta' => 'Kasus riil pabrik',
                    'headline' => 'Analisa Gangguan Langsung di Kelas.',
                    'body' => 'Peserta membahas kasus nyata dari unit operasi masing-masing.',
                    'points' => [
                        ['title' => 'Diskusi Aktif', 'desc' => 'Tanya jawab langsung bersama praktisi.'],
                        ['title' => 'Studi Kasus', 'desc' => 'Mengacu pada peralatan industri proses.'],
                    ],
                ],
                [
                    'tag' => 'Evaluasi',
                    'short_title' => 'Uji Praktik',
                    'short_meta' => 'Terarah dan jelas',
                    'headline' => 'Evaluasi Kompetensi Terarah.',
                    'body' => 'Penilaian dilakukan berbasis studi kasus dan praktik terapan.',
                    'points' => [
                        ['title' => 'Portal Peserta', 'desc' => 'Materi dan rekap progres tersimpan rapi.'],
                        ['title' => 'Rencana Aksi', 'desc' => 'Langkah tindak lanjut pasca kelas.'],
                    ],
                ],
                [
                    'tag' => 'Ulasan',
                    'short_title' => 'Verifikasi',
                    'short_meta' => 'Transparan',
                    'headline' => 'Ulasan Asli Tanpa Anonim.',
                    'body' => 'Setiap testimoni tayang setelah kelas berakhir dengan izin tertulis.',
                    'points' => [
                        ['title' => 'Terverifikasi', 'desc' => 'Terhubung langsung ke batch kelas.'],
                        ['title' => 'Izin Resmi', 'desc' => 'Disetujui peserta atau instansi.'],
                    ],
                ],
            ],
            'hook_prompt' => 'Ingin menjadwalkan pelatihan untuk tim Anda?',
            'primary_cta' => 'Cek Jadwal Terdekat',
            'secondary_cta' => 'Konsultasi Tim',
        ])
        ->assertRedirect('/admin/home-content?tab=experience');

    // Update contact section WhatsApp CTA label
    $this->actingAs($admin)
        ->put('/admin/home-content/contact', [
            'eyebrow' => 'Informasi kontak',
            'title' => 'Terhubung langsung dengan tim kami.',
            'lead' => 'Pilih saluran kontak yang paling nyaman untuk Anda.',
            'whatsapp_label' => 'WhatsApp',
            'whatsapp_cta' => 'Hubungi via WhatsApp',
            'whatsapp_note' => 'Balasan cepat pada jam kerja.',
            'email_label' => 'Email Resmi',
            'email_note' => 'Untuk penawaran dan proposal in-house.',
            'address_label' => 'Lokasi kantor',
            'primary_cta' => 'Kirim Pesan',
            'secondary_cta' => 'Tentang & FAQ',
            'directions_label' => 'Lihat Rute',
        ])
        ->assertRedirect('/admin/home-content?tab=contact');

    $this->get('/')
        ->assertOk()
        ->assertSee('Kurikulum Teknis Industri Energi.')
        ->assertSee('data-program-autoplay-interval="4200"', false)
        ->assertSee('Analisa Gangguan Langsung di Kelas.')
        ->assertSee('Cek Jadwal Terdekat')
        ->assertSee('Hubungi via WhatsApp');

    expect(AuditLog::where('action', 'home.content.updated')->count())->toBe(3);

    // Resetting site settings must NOT wipe homepage CMS content
    $this->actingAs($admin)->post('/admin/settings/reset')->assertRedirect();
    $this->get('/')->assertOk()->assertSee('Kurikulum Teknis Industri Energi.');

    // Resetting only experience restores experience default while preserving catalog
    $this->actingAs($admin)
        ->post('/admin/home-content/experience/reset')
        ->assertRedirect('/admin/home-content?tab=experience');

    $this->get('/')
        ->assertOk()
        ->assertSee('Kurikulum Teknis Industri Energi.')
        ->assertSee('Bahas Masalah Mesin yang Anda Hadapi Sendiri.');
});
