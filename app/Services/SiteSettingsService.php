<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SiteSettingsService
{
    public const CACHE_KEY = 'migas.site_settings.v1';

    /**
     * Keys manageable from the Admin Panel and mapped into config('migas.*').
     *
     * @var list<string>
     */
    public const MANAGED_KEYS = [
        'company',
        'brand',
        'email',
        'whatsapp_display',
        'whatsapp_url',
        'city',
        'studio_address',
        'maps_query',
        'maps_embed_url',
        'maps_embed_satellite_url',
        'maps_directions_url',
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Merge persisted database overrides into runtime config('migas').
     */
    public function hydrateConfig(): void
    {
        $overrides = $this->storedValues();
        if ($overrides === []) {
            return;
        }

        $merged = array_merge((array) config('migas', []), $overrides);
        config(['migas' => $merged]);
    }

    /**
     * Return full merged settings array for display/editing in the Admin Panel.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        $defaults = $this->defaults();
        $stored = $this->storedValues();

        $merged = [];
        foreach (self::MANAGED_KEYS as $key) {
            $merged[$key] = (string) ($stored[$key] ?? $defaults[$key] ?? '');
        }

        return $merged;
    }

    /**
     * Persist updated website settings, refresh cache + runtime config, and log audit trail.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $actor, array $input): void
    {
        $defaults = $this->defaults();
        $mapsQuery = trim((string) ($input['maps_query'] ?? ''));
        $studioAddress = trim((string) ($input['studio_address'] ?? $defaults['studio_address']));
        $effectiveMapsQuery = $mapsQuery !== '' ? $mapsQuery : $studioAddress;

        $whatsappDisplay = trim((string) ($input['whatsapp_display'] ?? $defaults['whatsapp_display']));
        $whatsappUrl = trim((string) ($input['whatsapp_url'] ?? ''));
        if ($whatsappUrl === '') {
            $whatsappUrl = $this->buildWhatsappUrl($whatsappDisplay) ?: $defaults['whatsapp_url'];
        }

        $mapsEmbedUrl = trim((string) ($input['maps_embed_url'] ?? ''));
        if ($mapsEmbedUrl === '') {
            $mapsEmbedUrl = $this->buildMapsEmbedUrl($effectiveMapsQuery, 'm', 16);
        }

        $mapsSatelliteUrl = trim((string) ($input['maps_embed_satellite_url'] ?? ''));
        if ($mapsSatelliteUrl === '') {
            $mapsSatelliteUrl = $this->buildMapsEmbedUrl($effectiveMapsQuery, 'h', 17);
        }

        $mapsDirectionsUrl = trim((string) ($input['maps_directions_url'] ?? ''));
        if ($mapsDirectionsUrl === '') {
            $mapsDirectionsUrl = $this->buildMapsDirectionsUrl($effectiveMapsQuery);
        }

        $payload = [
            'company' => trim((string) ($input['company'] ?? $defaults['company'])),
            'brand' => trim((string) ($input['brand'] ?? $defaults['brand'])),
            'email' => strtolower(trim((string) ($input['email'] ?? $defaults['email']))),
            'whatsapp_display' => $whatsappDisplay,
            'whatsapp_url' => $whatsappUrl,
            'city' => trim((string) ($input['city'] ?? $defaults['city'])),
            'studio_address' => $studioAddress,
            'maps_query' => $effectiveMapsQuery,
            'maps_embed_url' => $mapsEmbedUrl,
            'maps_embed_satellite_url' => $mapsSatelliteUrl,
            'maps_directions_url' => $mapsDirectionsUrl,
        ];

        DB::transaction(function () use ($payload, $actor): void {
            foreach ($payload as $key => $value) {
                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
                        'updated_by' => $actor->id,
                    ]
                );
            }
        });

        Cache::forget(self::CACHE_KEY);
        $this->hydrateConfig();

        $this->audit->log('site.settings.updated', $actor, null, [
            'company' => $payload['company'],
            'email' => $payload['email'],
            'city' => $payload['city'],
        ]);
    }

    /**
     * Reset all stored website identity/contact settings back to config/migas.php defaults.
     */
    public function reset(User $actor): void
    {
        SiteSetting::query()->whereIn('key', self::MANAGED_KEYS)->delete();
        Cache::forget(self::CACHE_KEY);

        $defaults = $this->defaults();
        config(['migas' => array_merge((array) config('migas', []), $defaults)]);

        $this->audit->log('site.settings.reset', $actor);
    }

    public function buildMapsEmbedUrl(string $query, string $mapType = 'm', int $zoom = 16): string
    {
        $encoded = urlencode(trim($query));

        return "https://www.google.com/maps?q={$encoded}&t={$mapType}&z={$zoom}&hl=id&output=embed";
    }

    public function buildMapsDirectionsUrl(string $query): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode(trim($query));
    }

    public function buildWhatsappUrl(string $displayPhone): ?string
    {
        $digits = preg_replace('/\D+/', '', $displayPhone) ?? '';
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * @return array<string, string>
     */
    private function storedValues(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 300, static function (): array {
                if (! Schema::hasTable('site_settings')) {
                    return [];
                }

                return SiteSetting::query()
                    ->whereIn('key', self::MANAGED_KEYS)
                    ->pluck('value', 'key')
                    ->filter(static fn ($v): bool => $v !== null && trim((string) $v) !== '')
                    ->map(static fn ($v): string => (string) $v)
                    ->all();
            });
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<string, string>
     */
    private function defaults(): array
    {
        $base = (array) require config_path('migas.php');
        $base['maps_query'] = $base['maps_query']
            ?? 'Perum Griya Mlati Indah B4, Mulungan Kulon, Sendangadi, Mlati, Sleman, Yogyakarta 55285';

        return array_map(static fn ($v): string => (string) $v, $base);
    }
}
