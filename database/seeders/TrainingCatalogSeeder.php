<?php

namespace Database\Seeders;

use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use Illuminate\Database\Seeder;

class TrainingCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['slug' => 'rcm', 'sort_order' => 1, 'title' => 'RCM', 'subtitle' => 'Reliability Centered Maintenance', 'category' => 'Reliability', 'description' => 'Topik pemeliharaan berpusat pada keandalan.', 'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85'],
            ['slug' => 'gas-engine-maintenance', 'sort_order' => 2, 'title' => 'Gas Engine Maintenance', 'subtitle' => 'Compressor & Generator', 'category' => 'Equipment', 'description' => 'Pemeliharaan mesin gas, kompresor, dan generator.', 'image' => 'https://images.unsplash.com/photo-1487875961445-47a00398c267?auto=format&fit=crop&w=1200&q=85'],
            ['slug' => 'plant-assessment', 'sort_order' => 3, 'title' => 'Plant Assessment', 'subtitle' => 'Remaining Life / Condition Review', 'category' => 'Reliability', 'description' => 'Tinjauan remaining life dan kondisi aset.', 'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=85'],
            ['slug' => 'troubleshooting', 'sort_order' => 4, 'title' => 'Troubleshooting', 'subtitle' => 'Metodologi diagnosa kegagalan', 'category' => 'Diagnostics', 'description' => 'Metodologi untuk mendiagnosa kegagalan.', 'image' => 'assets/images/troubleshooting-training.png'],
            ['slug' => 'turbomachinery', 'sort_order' => 5, 'title' => 'Turbomachinery', 'subtitle' => 'Turbin, kompresor & rotating equipment', 'category' => 'Equipment', 'description' => 'Topik turbin, kompresor, dan peralatan berputar.', 'image' => 'https://images.unsplash.com/photo-1531988042231-d39a9cc12a9a?auto=format&fit=crop&w=1200&q=85'],
            ['slug' => 'vibration-analysis', 'sort_order' => 6, 'title' => 'Vibration Analysis', 'subtitle' => 'Pengukuran & interpretasi getaran', 'category' => 'Diagnostics', 'description' => 'Topik pengukuran dan interpretasi getaran.', 'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=85'],
            ['slug' => 'lube-oil-analysis', 'sort_order' => 7, 'title' => 'Lube Oil Analysis', 'subtitle' => 'Analisis pelumas dan kondisi mesin', 'category' => 'Diagnostics', 'description' => 'Topik analisis pelumas dan kondisi mesin.', 'image' => 'assets/images/lube-oil-analysis.png'],
            ['slug' => 'guest-lecture', 'sort_order' => 8, 'title' => 'Guest Lecture', 'subtitle' => 'Sharing teknis untuk kampus', 'category' => 'Academic', 'description' => 'Sesi berbagi teknis untuk kampus atau asosiasi.', 'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=85'],
        ];

        foreach ($programs as $program) {
            TrainingProgram::updateOrCreate(
                ['slug' => $program['slug']],
                [...$program, 'is_active' => true]
            );
        }

        $batches = [
            ['program_slug' => 'rcm', 'start_date' => '2026-12-15', 'end_date' => '2026-12-16', 'delivery_format' => 'Daring (kelas langsung)', 'location' => null, 'status' => 'proposed'],
            ['program_slug' => 'vibration-analysis', 'start_date' => '2027-01-19', 'end_date' => '2027-01-21', 'delivery_format' => 'Daring (kelas langsung)', 'location' => null, 'status' => 'proposed'],
            ['program_slug' => 'gas-engine-maintenance', 'start_date' => '2027-02-16', 'end_date' => '2027-02-17', 'delivery_format' => 'Daring (kelas langsung)', 'location' => null, 'status' => 'proposed'],
        ];

        foreach ($batches as $batch) {
            TrainingBatch::updateOrCreate(
                [
                    'program_slug' => $batch['program_slug'],
                    'start_date' => $batch['start_date'],
                    'end_date' => $batch['end_date'],
                ],
                [
                    'delivery_format' => $batch['delivery_format'],
                    'location' => $batch['location'],
                    'status' => $batch['status'],
                ]
            );
        }
    }
}
