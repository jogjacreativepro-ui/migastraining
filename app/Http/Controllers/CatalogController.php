<?php

namespace App\Http\Controllers;

use App\Models\TrainingProgram;
use App\Services\CatalogService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function programs(): View
    {
        $programItems = TrainingProgram::query()->active()->get();

        return view('pages.programs', [
            'pageTitle' => 'Katalog Program Pelatihan',
            'programItems' => $programItems,
        ]);
    }

    public function showProgram(TrainingProgram $program, CatalogService $catalog): View
    {
        abort_unless($program->is_active, 404);

        $program->load(['detail', 'instructors' => fn ($q) => $q->where('is_published', true)]);
        $batches = $catalog->availableBatches($program->slug);

        return view('pages.program', [
            'pageTitle' => $program->title,
            'program' => $program,
            'batches' => $batches,
        ]);
    }

    public function publicTraining(Request $request, CatalogService $catalog): View
    {
        $batches = $catalog->availableBatches();

        $monthParam = (string) $request->query('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthParam)) {
            $monthParam = now()->format('Y-m');
        }

        $calendarStart = CarbonImmutable::createFromFormat('Y-m-d', $monthParam.'-01');
        $events = $batches->map(fn ($b) => [
            'date' => $b->start_date->format('Y-m-d'),
            'title' => $b->program->title,
            'url' => route('programs.show', $b->program_slug),
        ])->all();

        return view('pages.public-training', [
            'pageTitle' => 'Jadwal Public Training',
            'batches' => $batches,
            'calendarStart' => $calendarStart,
            'calendarEvents' => $events,
        ]);
    }
}
