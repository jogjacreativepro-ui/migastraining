<?php

namespace App\Services;

class ReliabilityCatalog
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public function categories(): array
    {
        return [
            'services' => [
                'title' => 'Reliability Services',
                'eyebrow' => 'ANALISIS & STRATEGI ASET',
                'headline' => 'Kenali kondisi aset. Tentukan langkah berikutnya.',
                'description' => 'Mulai dari gejala di lapangan hingga prioritas pemeliharaan. Telusuri ruang lingkup analisis yang sesuai dengan tantangan operasi Anda.',
                'image' => 'engineering',
                'groups' => [
                    'asset-wellness' => 'Asset Wellness Analysis',
                    'life-cycle' => 'Life Cycle Strategy',
                    'field-engineering' => 'Field Engineering and Analysis',
                ],
            ],
            'technology' => [
                'title' => 'Reliability Technology',
                'eyebrow' => 'PEMANTAUAN & TEKNOLOGI',
                'headline' => 'Data yang tepat untuk peralatan yang berbeda.',
                'description' => 'Setiap aset memiliki kondisi operasi dan kebutuhan informasi sendiri. Temukan pendekatan pemantauan untuk motor, pompa, turbin, dan peralatan pendukung fasilitas.',
                'image' => 'plant',
                'groups' => [
                    'rotating' => 'Rotating Equipment',
                    'electrical' => 'Electrical Assets',
                    'installation' => 'Machinery Installation',
                ],
            ],
            'competency' => [
                'title' => 'Reliability Competency',
                'eyebrow' => 'PENGEMBANGAN KOMPETENSI',
                'headline' => 'Pengetahuan teknis yang terhubung dengan pekerjaan.',
                'description' => 'Rancang pembelajaran berdasarkan pengalaman peserta, alat yang digunakan, serta persoalan yang mereka hadapi dalam kegiatan pemeliharaan.',
                'image' => 'learning',
                'groups' => [
                    'management' => 'Reliability Management',
                    'condition' => 'Condition Management',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function items(): array
    {
        static $items = null;

        if ($items === null) {
            $path = resource_path('data/reliability-services.json');
            $rows = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            $items = [];
            foreach ($rows as $row) {
                $items[$row['slug']] = $row;
            }
        }

        return $items;
    }

    public function find(string $slug): ?array
    {
        return $this->items()[$slug] ?? null;
    }

    public function imagePath(string $key): string
    {
        $safe = in_array($key, ['engineering', 'plant', 'oil', 'learning'], true) ? $key : 'engineering';

        return 'assets/images/services/'.$safe.'.jpg';
    }

    public function inquiryUrl(array $item): string
    {
        $text = 'Halo tim MIGAS Training, saya ingin berdiskusi mengenai '.$item['title'].'. Mohon informasi ruang lingkup, kebutuhan data, dan ketersediaannya.';

        return config('migas.whatsapp_url').'?text='.rawurlencode($text);
    }
}
