<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Response;

class CertificateVerificationController extends Controller
{
    public function show(string $token): Response
    {
        $certificate = $this->findVerified($token);
        $status = $certificate ? 200 : 404;

        return response()->view('pages.verify', [
            'pageTitle' => 'Verifikasi Sertifikat',
            'certificate' => $certificate,
        ], $status);
    }

    public function qr(string $token, CertificateService $certificates): Response
    {
        $certificate = $this->findVerified($token);
        abort_if(! $certificate, 404);

        $svg = $certificates->qrSvg(route('verify.show', ['token' => $token]), 240);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function findVerified(string $token): ?Certificate
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        return Certificate::query()
            ->where('verification_token', $token)
            ->whereNull('revoked_at')
            ->whereHas('enrollment', fn ($q) => $q
                ->where('status', EnrollmentStatus::Completed->value)
                ->whereHas('registration', fn ($rq) => $rq->where('status', RegistrationStatus::Approved->value))
            )
            ->first();
    }
}
