<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationStatus;
use App\Models\AssignmentSubmission;
use App\Models\Certificate;
use App\Models\Lesson;
use App\Services\ProgressService;
use finfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateDownloadController extends Controller
{
    public function show(Request $request, ProgressService $progress, string $kind, ?int $id = null): BinaryFileResponse
    {
        $user = $request->user();
        $filePath = null;
        $downloadName = null;
        $inline = false;

        if ($kind === 'photo') {
            $filePath = $user->profile?->photo_path;
            $inline = true;
        } elseif ($kind === 'lesson') {
            $lessonQuery = Lesson::query()->whereKey($id);
            if (! $user->isAdmin()) {
                $lessonQuery->where('is_published', true);
            }
            $lesson = $lessonQuery->first();
            abort_if(! $lesson, 404);
            if (! $user->isAdmin()) {
                $progress->authorizeBatch($user, $lesson->batch_id);
            }
            $filePath = $lesson->file_path;
            $downloadName = $lesson->file_name;
        } elseif ($kind === 'submission') {
            $submissionQuery = AssignmentSubmission::query()->with('assignment')->whereKey($id);
            if (! $user->isAdmin()) {
                $submissionQuery->where('user_id', $user->id);
            }
            $submission = $submissionQuery->first();
            abort_if(! $submission, 404);
            if (! $user->isAdmin()) {
                $progress->authorizeBatch($user, $submission->assignment->batch_id);
            }
            $filePath = $submission->file_path;
            $downloadName = $submission->file_name;
        } elseif ($kind === 'certificate') {
            $certificate = Certificate::query()
                ->whereKey($id)
                ->whereNull('revoked_at')
                ->whereHas('enrollment', fn ($q) => $q
                    ->where('status', EnrollmentStatus::Completed->value)
                    ->whereHas('registration', fn ($rq) => $rq
                        ->where('user_id', $user->id)
                        ->where('status', RegistrationStatus::Approved->value)
                    )
                )
                ->first();
            abort_if(! $certificate, 404);
            $filePath = $certificate->file_path;
            $downloadName = 'sertifikat.pdf';
        } else {
            abort(404);
        }

        abort_if(blank($filePath), 404, 'File tidak tersedia.');

        $disk = Storage::disk('local');
        $safeName = basename((string) $filePath);
        abort_unless($disk->exists($safeName), 404, 'File tidak tersedia.');

        $absolutePath = $disk->path($safeName);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($absolutePath) ?: 'application/octet-stream';

        if ($inline && ! in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true)) {
            abort(403, 'Format tidak didukung.');
        }

        if ($kind === 'lesson' && $request->query('inline') === '1' && $mime === 'video/mp4') {
            $inline = true;
        }

        $filename = $downloadName ?: $safeName;
        $headers = [
            'Content-Type' => $mime,
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ];

        if ($inline) {
            return response()->file($absolutePath, $headers);
        }

        return response()->download($absolutePath, $filename, $headers);
    }
}
