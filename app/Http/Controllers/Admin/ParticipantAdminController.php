<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Enums\TrainingRequestStatus;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\TrainingRequest;
use App\Services\AuditLogger;
use App\Services\CertificateService;
use App\Services\ReviewService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParticipantAdminController extends BaseAdminController
{
    public function registrations(Request $request): View
    {
        $statusFilter = (string) $request->query('status', '');
        $paymentFilter = (string) $request->query('payment_status', '');
        $search = trim((string) $request->query('q', ''));

        $registrations = Registration::query()
            ->with(['user', 'batch.program'])
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($paymentFilter !== '', fn ($q) => $q->where('payment_status', $paymentFilter))
            ->when($search !== '', fn ($q) => $q->whereHas('user', fn ($uq) => $uq
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('registrations', 'Pendaftaran Peserta', [
            'registrations' => $registrations,
            'statusFilter' => $statusFilter,
            'paymentFilter' => $paymentFilter,
            'search' => $search,
            'reviewStatuses' => [
                RegistrationStatus::UnderReview,
                RegistrationStatus::Approved,
                RegistrationStatus::Rejected,
                RegistrationStatus::Cancelled,
            ],
            'allStatuses' => RegistrationStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }

    public function reviewRegistration(
        Request $request,
        Registration $registration,
        ReviewService $reviews,
    ): RedirectResponse {
        $data = $request->validate([
            'status' => ['required', Rule::enum(RegistrationStatus::class)],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
            'admin_remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $reviews->review(
                $request->user(),
                $registration,
                RegistrationStatus::from($data['status']),
                (string) ($data['admin_remarks'] ?? ''),
                PaymentStatus::from($data['payment_status']),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['admin' => $e->getMessage()]);
        }

        return back()->with('admin_flash', "Pendaftaran {$registration->code} berhasil diperbarui.");
    }

    public function enrollments(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $enrollments = Enrollment::query()
            ->with(['registration.user', 'registration.batch.program', 'certificate'])
            ->when($search !== '', fn ($q) => $q->whereHas('registration.user', fn ($uq) => $uq
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('enrollments', 'Peserta Aktif & Sertifikasi', compact('enrollments', 'search'));
    }

    public function issueCertificate(
        Request $request,
        Enrollment $enrollment,
        CertificateService $certificates,
    ): RedirectResponse {
        $data = $request->validate([
            'certificate_number' => ['required', 'string', 'regex:/^[A-Za-z0-9\/._-]{3,100}$/'],
            'pdf_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'certificate_number.regex' => 'Nomor sertifikat hanya boleh berisi huruf, angka, /, ., _, atau - (3–100 karakter).',
            'pdf_file.mimes' => 'File sertifikat wajib berformat PDF.',
        ]);

        try {
            $certificates->issue(
                $request->user(),
                $enrollment,
                $data['certificate_number'],
                $request->file('pdf_file'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['admin' => $e->getMessage()]);
        }

        return back()->with('admin_flash', "Sertifikat {$data['certificate_number']} resmi diterbitkan.");
    }

    public function requests(Request $request): View
    {
        $typeFilter = (string) $request->query('request_type', '');
        $statusFilter = (string) $request->query('status', '');

        $requests = TrainingRequest::query()
            ->with('program')
            ->when($typeFilter !== '', fn ($q) => $q->where('request_type', $typeFilter))
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('requests', 'Daftar Minat & Lead', [
            'requests' => $requests,
            'typeFilter' => $typeFilter,
            'statusFilter' => $statusFilter,
            'requestStatuses' => TrainingRequestStatus::cases(),
        ]);
    }

    public function updateRequest(
        Request $request,
        TrainingRequest $trainingRequest,
        AuditLogger $audit,
    ): RedirectResponse {
        $data = $request->validate([
            'status' => ['required', Rule::enum(TrainingRequestStatus::class)],
        ]);

        $trainingRequest->update(['status' => $data['status']]);
        $audit->log('training_request.updated', $request->user(), $trainingRequest->id, [
            'status' => $data['status'],
        ]);

        return back()->with('admin_flash', "Status permintaan {$trainingRequest->full_name} diperbarui.");
    }
}
