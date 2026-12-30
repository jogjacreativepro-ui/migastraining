<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BatchStatus;
use App\Enums\RegistrationStatus;
use App\Enums\TrainingRequestStatus;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\Instructor;
use App\Models\Registration;
use App\Models\Testimonial;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\TrainingRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends BaseAdminController
{
    public function index(): View
    {
        $stats = [
            'active_batches' => TrainingBatch::query()
                ->where('status', BatchStatus::Confirmed->value)
                ->whereDate('end_date', '>=', today())
                ->count(),
            'pending_registrations' => Registration::query()
                ->whereIn('status', [RegistrationStatus::Pending->value, RegistrationStatus::UnderReview->value])
                ->count(),
            'new_requests' => TrainingRequest::query()
                ->where('status', TrainingRequestStatus::New->value)
                ->count(),
            'active_certificates' => Certificate::query()
                ->whereNull('revoked_at')
                ->count(),
        ];

        $contentStats = [
            'active_programs' => TrainingProgram::query()->where('is_active', true)->count(),
            'total_programs' => TrainingProgram::query()->count(),
            'published_instructors' => Instructor::query()->where('is_published', true)->count(),
            'published_articles' => Article::query()->whereNotNull('published_at')->count(),
            'published_testimonials' => Testimonial::query()->where('is_published', true)->count(),
            'published_faqs' => Faq::query()->where('is_published', true)->count(),
            'total_participants' => User::query()->where('role', 'participant')->count(),
        ];

        $pendingRegistrations = Registration::query()
            ->with(['user', 'batch.program'])
            ->whereIn('status', [RegistrationStatus::Pending->value, RegistrationStatus::UnderReview->value])
            ->latest()
            ->limit(6)
            ->get();

        $newRequests = TrainingRequest::query()
            ->where('status', TrainingRequestStatus::New->value)
            ->latest()
            ->limit(6)
            ->get();

        $recentLogs = AuditLog::query()
            ->with('actor')
            ->latest('created_at')
            ->limit(8)
            ->get();

        return $this->renderAdmin('overview', 'Dasbor Admin', compact(
            'stats',
            'contentStats',
            'pendingRegistrations',
            'newRequests',
            'recentLogs',
        ));
    }

    public function auditLogs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $logs = AuditLog::query()
            ->with('actor')
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('action', 'like', "%{$search}%")
                ->orWhere('detail', 'like', "%{$search}%")
            ))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return $this->renderAdmin('audit-logs', 'Log Audit', compact('logs', 'search'));
    }
}
