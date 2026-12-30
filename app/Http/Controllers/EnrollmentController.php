<?php

namespace App\Http\Controllers;

use App\Models\TrainingBatch;
use App\Services\RegistrationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function show(TrainingBatch $batch): View
    {
        $batch->load(['program', 'setting']);
        abort_unless($batch->program?->is_active, 404);

        return view('pages.enroll', [
            'pageTitle' => 'Konfirmasi Pendaftaran — '.$batch->program->title,
            'batch' => $batch,
        ]);
    }

    public function store(Request $request, TrainingBatch $batch, RegistrationService $registrations): RedirectResponse
    {
        if ($request->input('consent') !== '1') {
            return back()->withErrors(['consent' => 'Persetujuan pendaftaran wajib dicentang.']);
        }

        try {
            $registration = $registrations->register($request->user(), $batch->id);
        } catch (DomainException $e) {
            return back()->withErrors(['enrollment' => $e->getMessage()]);
        }

        return redirect()
            ->route('portal.view', ['view' => 'registrations', 'id' => $registration->id])
            ->with('portal_flash', 'Pendaftaran berhasil. Tunggu verifikasi admin.');
    }
}
