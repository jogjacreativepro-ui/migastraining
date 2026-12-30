<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Models\Article;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Testimonial;
use App\Models\TrainingProgram;
use App\Services\HomeContentService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HomeContentService $homeContent): View
    {
        $featuredPrograms = TrainingProgram::query()->active()->get();

        $publishedArticles = Article::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $proposedInsights = [
            [
                'category' => 'Reliability',
                'date' => 'Usulan redaksi',
                'title' => 'Apa itu Reliability Centered Maintenance?',
                'excerpt' => 'Memahami cara menyusun strategi pemeliharaan berbasis fungsi aset, mode kegagalan, dan dampak operasional.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=900&q=85',
                'slug' => null,
            ],
            [
                'category' => 'Diagnostics',
                'date' => 'Usulan redaksi',
                'title' => 'Kapan Vibration Analysis diperlukan?',
                'excerpt' => 'Mengenali gejala getaran abnormal pada pompa, motor, dan kompresor sebelum berkembang menjadi gangguan operasi.',
                'image' => 'https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=900&q=85',
                'slug' => null,
            ],
            [
                'category' => 'Diagnostics',
                'date' => 'Usulan redaksi',
                'title' => 'Memahami analisis pelumas dan kondisi mesin',
                'excerpt' => 'Membaca indikator keausan logam, kontaminasi, dan degradasi oli untuk menjaga keandalan komponen berputar.',
                'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=85',
                'slug' => null,
            ],
        ];

        $stats = [
            'programs' => $featuredPrograms->count(),
            'instructors' => Instructor::query()->published()->count(),
            'completed' => Enrollment::query()->where('status', EnrollmentStatus::Completed->value)->count(),
        ];

        $instructors = Instructor::query()->published()->latest('id')->limit(3)->get();
        $testimonials = Testimonial::query()->published()->latest('id')->limit(3)->get();

        return view('pages.home', [
            'isHomePage' => true,
            'pageTitle' => 'Pelatihan Industri & Reliability',
            'featuredPrograms' => $featuredPrograms,
            'publishedArticles' => $publishedArticles,
            'proposedInsights' => $proposedInsights,
            'stats' => $stats,
            'instructors' => $instructors,
            'testimonials' => $testimonials,
            'homeContent' => $homeContent->all(),
        ]);
    }
}
