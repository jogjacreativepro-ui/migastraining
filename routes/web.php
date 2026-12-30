<?php

use App\Http\Controllers\Admin\CatalogAdminController;
use App\Http\Controllers\Admin\ContentAdminController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HomeContentAdminController;
use App\Http\Controllers\Admin\LearningAdminController;
use App\Http\Controllers\Admin\ParticipantAdminController;
use App\Http\Controllers\Admin\SiteSettingsAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PrivateDownloadController;
use App\Http\Controllers\TrainingRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('/programs', [CatalogController::class, 'programs'])->name('programs.index');
Route::get('/programs/{program:slug}', [CatalogController::class, 'showProgram'])->name('programs.show');
Route::get('/public-training', [CatalogController::class, 'publicTraining'])->name('public-training');
Route::get('/in-house', [ContentController::class, 'inHouse'])->name('in-house');
Route::get('/contact', [TrainingRequestController::class, 'create'])->name('contact');
Route::post('/contact', [TrainingRequestController::class, 'store'])->name('contact.store');
Route::get('/instructors', [ContentController::class, 'instructors'])->name('instructors');
Route::get('/insights', [ContentController::class, 'insights'])->name('insights');
Route::get('/insights/{article:slug}', [ContentController::class, 'article'])->name('articles.show');
Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/privacy', [ContentController::class, 'privacy'])->name('privacy');
Route::get('/services', [ContentController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [ContentController::class, 'serviceDetail'])->name('services.show');

// Certificate Verification & Health
Route::get('/verify/{token}', [CertificateVerificationController::class, 'show'])->name('verify.show');
Route::get('/verify/{token}/qr', [CertificateVerificationController::class, 'qr'])->name('verify.qr');
Route::get('/health', HealthController::class)->name('health');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Participant Portal, Enrollment & Private Files
Route::middleware('auth')->group(function () {
    Route::get('/enroll/{batch}', [EnrollmentController::class, 'show'])->name('enroll.show');
    Route::post('/enroll/{batch}', [EnrollmentController::class, 'store'])->name('enroll.store');

    Route::get('/files/{kind}/{id?}', [PrivateDownloadController::class, 'show'])->name('files.show');

    Route::get('/portal', fn () => redirect()->route('portal.view', 'overview'))->name('portal.index');
    Route::get('/portal/{view}', [PortalController::class, 'show'])
        ->where('view', 'overview|training|registrations|learning|schedule|attendance|assessments|certificates|notifications|profile')
        ->name('portal.view');

    Route::post('/portal/registrations/{registration}/cancel', [PortalController::class, 'cancelRegistration'])->name('portal.registrations.cancel');
    Route::post('/portal/lessons/{lesson}/complete', [PortalController::class, 'completeLesson'])->name('portal.lessons.complete');
    Route::post('/portal/assignments/{assignment}/submit', [PortalController::class, 'submitAssignment'])->name('portal.assignments.submit');
    Route::post('/portal/attendance/{session}/checkin', [PortalController::class, 'checkIn'])->name('portal.attendance.checkin');
    Route::post('/portal/assessments/{assessment}/start', [PortalController::class, 'startAssessment'])->name('portal.assessments.start');
    Route::post('/portal/assessments/{assessment}/submit', [PortalController::class, 'submitAssessment'])->name('portal.assessments.submit');
    Route::post('/portal/notifications/read-all', [PortalController::class, 'readAllNotifications'])->name('portal.notifications.read');
    Route::post('/portal/profile', [PortalController::class, 'updateProfile'])->name('portal.profile.update');
    Route::post('/portal/password', [PortalController::class, 'updatePassword'])->name('portal.password.update');
});

// Custom Administrator Panel (standalone admin workspace)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/home-content', [HomeContentAdminController::class, 'edit'])->name('home-content.edit');
    Route::put('/home-content/{section}', [HomeContentAdminController::class, 'update'])->name('home-content.update');
    Route::post('/home-content/{section}/reset', [HomeContentAdminController::class, 'reset'])->name('home-content.reset');
    Route::get('/settings', [SiteSettingsAdminController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SiteSettingsAdminController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [SiteSettingsAdminController::class, 'reset'])->name('settings.reset');
    Route::get('/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('audit-logs.index');

    Route::get('/programs', [CatalogAdminController::class, 'programs'])->name('programs.index');
    Route::post('/programs', [CatalogAdminController::class, 'storeProgram'])->name('programs.store');
    Route::put('/programs/{program:id}', [CatalogAdminController::class, 'updateProgram'])->name('programs.update');
    Route::delete('/programs/{program:id}', [CatalogAdminController::class, 'destroyProgram'])->name('programs.destroy');

    Route::get('/batches', [CatalogAdminController::class, 'batches'])->name('batches.index');
    Route::post('/batches', [CatalogAdminController::class, 'storeBatch'])->name('batches.store');
    Route::put('/batches/{batch}', [CatalogAdminController::class, 'updateBatch'])->name('batches.update');
    Route::delete('/batches/{batch}', [CatalogAdminController::class, 'destroyBatch'])->name('batches.destroy');

    Route::get('/sessions', [CatalogAdminController::class, 'sessions'])->name('sessions.index');
    Route::post('/sessions', [CatalogAdminController::class, 'storeSession'])->name('sessions.store');
    Route::put('/sessions/{session}', [CatalogAdminController::class, 'updateSession'])->name('sessions.update');
    Route::delete('/sessions/{session}', [CatalogAdminController::class, 'destroySession'])->name('sessions.destroy');
    Route::post('/sessions/{session}/open-attendance', [CatalogAdminController::class, 'openAttendance'])->name('sessions.open-attendance');

    Route::get('/registrations', [ParticipantAdminController::class, 'registrations'])->name('registrations.index');
    Route::post('/registrations/{registration}/review', [ParticipantAdminController::class, 'reviewRegistration'])->name('registrations.review');
    Route::get('/enrollments', [ParticipantAdminController::class, 'enrollments'])->name('enrollments.index');
    Route::post('/enrollments/{enrollment}/certificate', [ParticipantAdminController::class, 'issueCertificate'])->name('enrollments.issue-certificate');
    Route::get('/requests', [ParticipantAdminController::class, 'requests'])->name('requests.index');
    Route::put('/requests/{trainingRequest}', [ParticipantAdminController::class, 'updateRequest'])->name('requests.update');

    Route::get('/lessons', [LearningAdminController::class, 'lessons'])->name('lessons.index');
    Route::post('/lessons', [LearningAdminController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [LearningAdminController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [LearningAdminController::class, 'destroyLesson'])->name('lessons.destroy');

    Route::get('/assignments', [LearningAdminController::class, 'assignments'])->name('assignments.index');
    Route::post('/assignments', [LearningAdminController::class, 'storeAssignment'])->name('assignments.store');
    Route::put('/assignments/{assignment}', [LearningAdminController::class, 'updateAssignment'])->name('assignments.update');
    Route::delete('/assignments/{assignment}', [LearningAdminController::class, 'destroyAssignment'])->name('assignments.destroy');

    Route::get('/submissions', [LearningAdminController::class, 'submissions'])->name('submissions.index');
    Route::post('/submissions/{submission}/grade', [LearningAdminController::class, 'gradeSubmission'])->name('submissions.grade');

    Route::get('/assessments', [LearningAdminController::class, 'assessments'])->name('assessments.index');
    Route::post('/assessments', [LearningAdminController::class, 'storeAssessment'])->name('assessments.store');
    Route::put('/assessments/{assessment}', [LearningAdminController::class, 'updateAssessment'])->name('assessments.update');
    Route::delete('/assessments/{assessment}', [LearningAdminController::class, 'destroyAssessment'])->name('assessments.destroy');
    Route::post('/assessments/{assessment}/grade-practical', [LearningAdminController::class, 'gradePractical'])->name('assessments.grade-practical');

    Route::get('/certificates', [ContentAdminController::class, 'certificates'])->name('certificates.index');
    Route::post('/certificates/{certificate}/revoke', [ContentAdminController::class, 'revokeCertificate'])->name('certificates.revoke');

    Route::get('/instructors', [ContentAdminController::class, 'instructors'])->name('instructors.index');
    Route::post('/instructors', [ContentAdminController::class, 'storeInstructor'])->name('instructors.store');
    Route::put('/instructors/{instructor}', [ContentAdminController::class, 'updateInstructor'])->name('instructors.update');
    Route::delete('/instructors/{instructor}', [ContentAdminController::class, 'destroyInstructor'])->name('instructors.destroy');

    Route::get('/articles', [ContentAdminController::class, 'articles'])->name('articles.index');
    Route::post('/articles', [ContentAdminController::class, 'storeArticle'])->name('articles.store');
    Route::put('/articles/{article:id}', [ContentAdminController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{article:id}', [ContentAdminController::class, 'destroyArticle'])->name('articles.destroy');

    Route::get('/testimonials', [ContentAdminController::class, 'testimonials'])->name('testimonials.index');
    Route::post('/testimonials', [ContentAdminController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::put('/testimonials/{testimonial}', [ContentAdminController::class, 'updateTestimonial'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [ContentAdminController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    Route::get('/faqs', [ContentAdminController::class, 'faqs'])->name('faqs.index');
    Route::post('/faqs', [ContentAdminController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [ContentAdminController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [ContentAdminController::class, 'destroyFaq'])->name('faqs.destroy');
});

// Legacy PHP URL Compatibility Redirects (for bookmarks & printed QR codes)
Route::get('/index.php', fn (Request $r) => redirect()->route('home', $r->query(), 301));
Route::get('/programs.php', fn (Request $r) => redirect()->route('programs.index', $r->query(), 301));
Route::get('/program.php', fn (Request $r) => redirect()->route('programs.show', ['program' => $r->query('program', 'vibration-analysis')], 301));
Route::get('/public-training.php', fn (Request $r) => redirect()->route('public-training', $r->query(), 301));
Route::get('/in-house.php', fn () => redirect()->route('in-house', [], 301));
Route::get('/contact.php', fn (Request $r) => redirect()->route('contact', $r->query(), 301));
Route::get('/instructors.php', fn (Request $r) => redirect()->route('instructors', $r->query(), 301));
Route::get('/insights.php', fn (Request $r) => redirect()->route('insights', $r->query(), 301));
Route::get('/article.php', fn (Request $r) => redirect()->route('articles.show', ['article' => $r->query('slug', '')], 301));
Route::get('/about.php', fn () => redirect()->route('about', [], 301));
Route::get('/privacy.php', fn () => redirect()->route('privacy', [], 301));
Route::get('/services.php', fn (Request $r) => redirect()->route('services.index', $r->query(), 301));
Route::get('/service.php', fn (Request $r) => redirect()->route('services.show', ['slug' => $r->query('slug', '')], 301));
Route::get('/health.php', HealthController::class);
Route::get('/verify.php', function (Request $r) {
    $token = (string) $r->query('token', '');
    if ($token === '') {
        abort(404);
    }

    return $r->query('qr') === '1'
        ? redirect()->route('verify.qr', ['token' => $token], 301)
        : redirect()->route('verify.show', ['token' => $token], 301);
});
Route::get('/portal.php', function (Request $r) {
    $view = (string) $r->query('view', 'overview');

    return redirect()->route('portal.view', ['view' => $view, ...$r->except('view')], 301);
});
Route::get('/auth.php', function (Request $r) {
    return match ($r->query('mode')) {
        'register' => redirect()->route('register', [], 301),
        'forgot' => redirect()->route('password.request', [], 301),
        default => redirect()->route('login', [], 301),
    };
});
