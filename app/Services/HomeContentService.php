<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Throwable;

class HomeContentService
{
    public const CACHE_KEY = 'migas.home_content.v1';

    public const KEY_PREFIX = 'home.';

    /**
     * Editable homepage sections matching the current site architecture.
     *
     * @var list<string>
     */
    public const SECTIONS = [
        'catalog',
        'approach',
        'inhouse',
        'instructors',
        'experience',
        'contact',
    ];

    /**
     * Allowed Lucide icon slugs for instructor standards pillars.
     *
     * @var list<string>
     */
    public const ALLOWED_PILLAR_ICONS = [
        'factory',
        'book-open',
        'message-circle',
        'shield-check',
        'award',
        'users',
        'briefcase',
        'check-circle-2',
        'file-text',
        'layers',
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Return all homepage sections merged with persisted database overrides.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        $defaults = $this->defaults();
        $stored = $this->storedSections();

        $merged = [];
        foreach (self::SECTIONS as $section) {
            $merged[$section] = isset($stored[$section])
                ? $this->mergeSection($defaults[$section], $stored[$section])
                : $defaults[$section];
        }

        return $merged;
    }

    /**
     * Return a single merged section array.
     *
     * @return array<string, mixed>
     */
    public function section(string $section): array
    {
        $this->assertValidSection($section);

        return $this->all()[$section];
    }

    /**
     * Persist one homepage section into site_settings as JSON and refresh cache.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateSection(User $actor, string $section, array $data): void
    {
        $this->assertValidSection($section);

        $normalized = $this->mergeSection($this->defaults()[$section], $data);
        $encoded = json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        SiteSetting::query()->updateOrCreate(
            ['key' => self::KEY_PREFIX.$section],
            [
                'value' => $encoded,
                'updated_by' => $actor->id,
            ]
        );

        Cache::forget(self::CACHE_KEY);

        $this->audit->log('home.content.updated', $actor, null, [
            'section' => $section,
        ]);
    }

    /**
     * Reset a single section (or all homepage sections when null) back to defaults.
     */
    public function resetSection(User $actor, ?string $section = null): void
    {
        if ($section !== null) {
            $this->assertValidSection($section);
            SiteSetting::query()->where('key', self::KEY_PREFIX.$section)->delete();
        } else {
            SiteSetting::query()
                ->whereIn('key', array_map(static fn (string $s): string => self::KEY_PREFIX.$s, self::SECTIONS))
                ->delete();
        }

        Cache::forget(self::CACHE_KEY);

        $this->audit->log('home.content.reset', $actor, null, [
            'section' => $section ?? 'all',
        ]);
    }

    /**
     * Return last update metadata per section.
     *
     * @return array<string, array{updated_at: \Illuminate\Support\Carbon|null, updated_by: string|null}>
     */
    public function sectionMeta(): array
    {
        $meta = [];
        try {
            if (! Schema::hasTable('site_settings')) {
                return $meta;
            }

            $keys = array_map(static fn (string $s): string => self::KEY_PREFIX.$s, self::SECTIONS);
            $rows = SiteSetting::query()
                ->with('updater')
                ->whereIn('key', $keys)
                ->get();

            foreach ($rows as $row) {
                $name = substr($row->key, strlen(self::KEY_PREFIX));
                $meta[$name] = [
                    'updated_at' => $row->updated_at,
                    'updated_by' => $row->updater?->name,
                ];
            }
        } catch (Throwable) {
            return [];
        }

        return $meta;
    }

    /**
     * Default homepage content matching the redesigned public site copy.
     *
     * @return array<string, array<string, mixed>>
     */
    public function defaults(): array
    {
        return [
            'catalog' => [
                'eyebrow' => 'Katalog pelatihan',
                'title' => 'Delapan Topik untuk Kompetensi Industri.',
                'cta_label' => 'Buka Katalog Program',
                'autoplay' => true,
                'autoplay_interval' => 3500,
            ],
            'approach' => [
                'eyebrow' => 'Pendekatan pembelajaran',
                'title_line_1' => 'Teori secukupnya,',
                'title_line_2' => 'praktik semaksimalnya.',
                'lead' => 'Materi disusun oleh praktisi industri agar mudah diikuti dan langsung terpakai dalam pekerjaan sehari-hari di lapangan.',
                'stats' => [
                    ['label' => 'Program aktif', 'note' => 'Topik keandalan, operasi & perawatan'],
                    ['label' => 'Instruktur terbit', 'note' => 'Praktisi berpengalaman di industri'],
                    ['label' => 'Pelatihan selesai', 'note' => 'Tersedia daring, tatap muka & hybrid'],
                ],
                'rows' => [
                    ['title' => 'Langsung ke inti', 'desc' => 'Prinsip kerja mesin dan standar industri dijelaskan lugas tanpa teori yang berbelit.'],
                    ['title' => 'Bedah kasus lapangan', 'desc' => 'Membahas pola kerusakan dan langkah diagnosa nyata langsung bersama instruktur praktisi.'],
                    ['title' => 'Fleksibel untuk tim', 'desc' => 'Bisa diikuti secara daring, tatap muka, atau hybrid dengan evaluasi yang langsung terpakai.'],
                ],
                'footer_note' => 'Terbuka untuk kelas publik maupun pelatihan in-house perusahaan.',
                'cta_label' => 'Lihat Semua Program',
            ],
            'inhouse' => [
                'eyebrow' => 'Untuk perusahaan',
                'title' => 'Pelatihan In-House sesuai Kebutuhan Tim.',
                'lead' => 'HRD, manajer pemeliharaan, atau perusahaan dapat mengajukan pelatihan yang disesuaikan. Diskusi mencakup sektor industri, topik, jumlah peserta, lokasi atau format, target waktu, dan tujuan belajar.',
                'steps' => [
                    ['title' => 'Sektor Industri & Topik', 'desc' => 'Penyesuaian materi berdasarkan sektor industri serta topik teknis yang dibutuhkan tim.'],
                    ['title' => 'Peserta, Lokasi & Format', 'desc' => 'Perencanaan jumlah peserta serta pilihan lokasi atau format pelaksanaan pelatihan.'],
                    ['title' => 'Target Waktu & Tujuan Belajar', 'desc' => 'Penyelarasan jadwal pelaksanaan dan tujuan belajar sesuai kebutuhan perusahaan.'],
                ],
                'primary_cta' => 'Pelajari In-House',
                'secondary_cta' => 'Isi Formulir In-House',
            ],
            'instructors' => [
                'eyebrow' => 'Instruktur & praktisi',
                'title' => 'Diajar Langsung oleh Praktisi Lapangan.',
                'lead' => 'Bukan sekadar teori dari buku. Setiap sesi dipandu pengajar yang berpengalaman langsung dalam operasi, perawatan, dan keandalan mesin industri.',
                'primary_cta' => 'Informasi Instruktur',
                'secondary_cta_published' => 'Ajukan Guest Lecture',
                'secondary_cta_empty' => 'Minta Profil Pengajar',
                'pillars' => [
                    ['icon' => 'factory', 'title' => 'Pengalaman Lapangan', 'desc' => 'Terbiasa menangani langsung mesin, peralatan pabrik, dan sistem utilitas industri.'],
                    ['icon' => 'book-open', 'title' => 'Materi Mudah Dipahami', 'desc' => 'Silabus disusun sendiri oleh pengajar dengan bahasa yang ringkas dan runtut.'],
                    ['icon' => 'message-circle', 'title' => 'Fokus Diskusi Kasus', 'desc' => 'Membahas masalah nyata di tempat kerja beserta langkah penanganannya bersama peserta.'],
                    ['icon' => 'shield-check', 'title' => 'Profil Terverifikasi', 'desc' => 'Latar belakang dan kualifikasi setiap pengajar telah diverifikasi sebelum mengajar.'],
                ],
                'footer_note_published' => 'Setiap pengajar aktif di industri, menyusun materi sendiri, dan terverifikasi sebelum mengajar.',
                'footer_note_empty' => 'Profil lengkap dan CV singkat instruktur dapat diminta langsung melalui tim kami untuk kebutuhan pengajuan kelas.',
            ],
            'experience' => [
                'eyebrow' => 'Pengalaman peserta',
                'empty_title_1' => 'Bukan Sekadar Hadir',
                'empty_title_2' => 'Pulang Bawa Solusi',
                'empty_subtitle' => 'Arahkan kursor atau pilih tiap panel untuk melihat pengalaman nyata peserta dari sesi kelas sampai evaluasi akhir.',
                'published_title_1' => 'Suara Nyata dari',
                'published_title_2' => 'Ruang Kelas Industri',
                'published_subtitle' => 'Catatan terverifikasi langsung dari peserta yang telah menyelesaikan pelatihan bersama praktisi industri.',
                'blades' => [
                    [
                        'tag' => 'Pengalaman Kelas',
                        'short_title' => 'Di Dalam Kelas',
                        'short_meta' => 'Diskusi kasus nyata',
                        'headline' => 'Bahas Masalah Mesin yang Anda Hadapi Sendiri.',
                        'body' => 'Peserta diajak membawa persoalan peralatan dari tempat kerja untuk dibedah langsung bersama instruktur praktisi, sehingga diskusi terasa nyata dan relevan.',
                        'points' => [
                            ['title' => 'Format Interaktif', 'desc' => 'Diskusi dua arah langsung tanpa presentasi satu arah yang kaku.'],
                            ['title' => 'Konteks Lapangan', 'desc' => 'Studi kasus disesuaikan dengan karakter mesin dan operasi industri.'],
                        ],
                    ],
                    [
                        'tag' => 'Evaluasi Kompetensi',
                        'short_title' => 'Praktik & Evaluasi',
                        'short_meta' => 'Terukur dan terarah',
                        'headline' => 'Evaluasi Nyata, Bukan Sekadar Formalitas.',
                        'body' => 'Pemahaman diukur melalui studi kasus terarah, tanya jawab teknis, dan ringkasan tindak lanjut yang bisa langsung dibawa pulang ke tim operasional.',
                        'points' => [
                            ['title' => 'Portal Peserta', 'desc' => 'Materi, progres belajar, dan rekap sesi tersusun rapi dalam satu akses.'],
                            ['title' => 'Siap Diterapkan', 'desc' => 'Peserta pulang membawa langkah diagnosa yang jelas untuk pekerjaan.'],
                        ],
                    ],
                    [
                        'tag' => 'Transparansi Ulasan',
                        'short_title' => 'Setelah Pelatihan',
                        'short_meta' => 'Ulasan terverifikasi',
                        'headline' => 'Hanya Ulasan Asli dari Peserta yang Telah Lulus.',
                        'body' => 'Kami tidak menampilkan testimoni anonim atau buatan. Setiap kutipan peserta baru ditayangkan setelah sesi selesai dan memperoleh izin publikasi tertulis.',
                        'points' => [
                            ['title' => 'Tanpa Ulasan Anonim', 'desc' => 'Setiap masukan terhubung langsung ke kelas yang benar-benar berjalan.'],
                            ['title' => 'Izin Publikasi Resmi', 'desc' => 'Identitas dan catatan peserta tayang atas persetujuan resmi peserta atau instansi.'],
                        ],
                    ],
                ],
                'hook_prompt' => 'Siap merasakan langsung kelas teknis bersama praktisi industri?',
                'primary_cta' => 'Lihat Jadwal Pelatihan',
                'secondary_cta' => 'Diskusikan Kebutuhan Tim',
            ],
            'contact' => [
                'eyebrow' => 'Informasi kontak',
                'title' => 'Siap berdiskusi bersama tim kami?',
                'lead' => 'Hubungi langsung melalui WhatsApp atau email, atau jadwalkan kunjungan ke kantor koordinasi kami.',
                'whatsapp_label' => 'WhatsApp',
                'whatsapp_cta' => 'Mulai Chat WhatsApp',
                'whatsapp_note' => 'Respon cepat untuk jadwal dan konsultasi kelas.',
                'email_label' => 'Email Resmi',
                'email_note' => 'Proposal pelatihan in-house dan dokumen resmi.',
                'address_label' => 'Alamat kantor',
                'primary_cta' => 'Kirim Pesan',
                'secondary_cta' => 'Tentang & FAQ',
                'directions_label' => 'Petunjuk Arah',
            ],
        ];
    }

    private function assertValidSection(string $section): void
    {
        if (! in_array($section, self::SECTIONS, true)) {
            throw new InvalidArgumentException("Unknown homepage section: {$section}");
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function storedSections(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 300, static function (): array {
                if (! Schema::hasTable('site_settings')) {
                    return [];
                }

                $keys = array_map(static fn (string $s): string => self::KEY_PREFIX.$s, self::SECTIONS);
                $rows = SiteSetting::query()
                    ->whereIn('key', $keys)
                    ->pluck('value', 'key');

                $decoded = [];
                foreach ($rows as $key => $raw) {
                    if (! is_string($raw) || trim($raw) === '') {
                        continue;
                    }
                    $parsed = json_decode($raw, true);
                    if (is_array($parsed)) {
                        $decoded[substr((string) $key, strlen(self::KEY_PREFIX))] = $parsed;
                    }
                }

                return $decoded;
            });
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Recursively merge stored values onto default schema while preserving structure.
     *
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function mergeSection(array $defaults, array $override): array
    {
        $result = $defaults;

        foreach ($defaults as $key => $defaultVal) {
            if (! array_key_exists($key, $override)) {
                continue;
            }

            $value = $override[$key];

            if (is_bool($defaultVal)) {
                $result[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            } elseif (is_int($defaultVal)) {
                $result[$key] = max(1500, min(15000, (int) $value));
            } elseif (is_array($defaultVal) && is_array($value)) {
                if (array_is_list($defaultVal)) {
                    $mergedList = [];
                    foreach ($defaultVal as $idx => $defaultItem) {
                        $overrideItem = $value[$idx] ?? null;
                        if (is_array($defaultItem) && is_array($overrideItem)) {
                            $mergedList[] = $this->mergeSection($defaultItem, $overrideItem);
                        } else {
                            $mergedList[] = $defaultItem;
                        }
                    }
                    $result[$key] = $mergedList;
                } else {
                    $result[$key] = $this->mergeSection($defaultVal, $value);
                }
            } elseif (is_string($defaultVal) && is_scalar($value)) {
                $trimmed = trim((string) $value);
                if ($trimmed !== '') {
                    $result[$key] = $trimmed;
                }
            }
        }

        return $result;
    }
}
