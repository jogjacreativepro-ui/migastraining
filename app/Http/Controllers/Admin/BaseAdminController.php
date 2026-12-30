<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Enums\TrainingRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\TrainingRequest;
use Illuminate\View\View;

abstract class BaseAdminController extends Controller
{
    /**
     * Render a custom admin workspace view with shared navigation and live badge counts.
     *
     * @param  array<string, mixed>  $data
     */
    protected function renderAdmin(string $section, string $pageTitle, array $data = []): View
    {
        $pendingRegistrations = Registration::query()
            ->whereIn('status', [RegistrationStatus::Pending->value, RegistrationStatus::UnderReview->value])
            ->count();

        $newRequests = TrainingRequest::query()
            ->where('status', TrainingRequestStatus::New->value)
            ->count();

        $navigationGroups = [
            'Ringkasan' => [
                ['key' => 'overview', 'label' => 'Dasbor', 'route' => 'admin.dashboard', 'icon' => 'house', 'badge' => 0],
            ],
            'Katalog & Jadwal' => [
                ['key' => 'programs', 'label' => 'Program Pelatihan', 'route' => 'admin.programs.index', 'icon' => 'book-open', 'badge' => 0],
                ['key' => 'batches', 'label' => 'Jadwal & Batch', 'route' => 'admin.batches.index', 'icon' => 'calendar', 'badge' => 0],
                ['key' => 'sessions', 'label' => 'Sesi & Presensi', 'route' => 'admin.sessions.index', 'icon' => 'clock', 'badge' => 0],
            ],
            'Pendaftaran & Peserta' => [
                ['key' => 'registrations', 'label' => 'Pendaftaran', 'route' => 'admin.registrations.index', 'icon' => 'clipboard-list', 'badge' => $pendingRegistrations],
                ['key' => 'enrollments', 'label' => 'Peserta & Sertifikasi', 'route' => 'admin.enrollments.index', 'icon' => 'user', 'badge' => 0],
                ['key' => 'requests', 'label' => 'Daftar Minat & Lead', 'route' => 'admin.requests.index', 'icon' => 'mail', 'badge' => $newRequests],
            ],
            'Pembelajaran & Evaluasi' => [
                ['key' => 'lessons', 'label' => 'Materi Pembelajaran', 'route' => 'admin.lessons.index', 'icon' => 'file-text', 'badge' => 0],
                ['key' => 'assignments', 'label' => 'Tugas & Praktik', 'route' => 'admin.assignments.index', 'icon' => 'check-square', 'badge' => 0],
                ['key' => 'submissions', 'label' => 'Penilaian Tugas', 'route' => 'admin.submissions.index', 'icon' => 'check-circle-2', 'badge' => 0],
                ['key' => 'assessments', 'label' => 'Evaluasi & Soal', 'route' => 'admin.assessments.index', 'icon' => 'shield-check', 'badge' => 0],
            ],
            'Sertifikat & Konten' => [
                ['key' => 'home-content', 'label' => 'Konten Beranda', 'route' => 'admin.home-content.edit', 'icon' => 'layers', 'badge' => 0],
                ['key' => 'certificates', 'label' => 'Sertifikat Terbit', 'route' => 'admin.certificates.index', 'icon' => 'award', 'badge' => 0],
                ['key' => 'instructors', 'label' => 'Instruktur', 'route' => 'admin.instructors.index', 'icon' => 'user', 'badge' => 0],
                ['key' => 'articles', 'label' => 'Artikel', 'route' => 'admin.articles.index', 'icon' => 'file-text', 'badge' => 0],
                ['key' => 'testimonials', 'label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'check-circle-2', 'badge' => 0],
                ['key' => 'faqs', 'label' => 'FAQ', 'route' => 'admin.faqs.index', 'icon' => 'book-open', 'badge' => 0],
            ],
            'Pengaturan & Keamanan' => [
                ['key' => 'settings', 'label' => 'Pengaturan Website', 'route' => 'admin.settings.edit', 'icon' => 'settings', 'badge' => 0],
                ['key' => 'audit-logs', 'label' => 'Log Audit', 'route' => 'admin.audit-logs.index', 'icon' => 'shield-check', 'badge' => 0],
            ],
        ];

        $sectionDescriptions = [
            'overview' => 'Ringkasan operasional pelatihan, antrean verifikasi, dan inventaris konten MIGAS Training.',
            'programs' => 'Kelola katalog program pelatihan, kurikulum, instruktur pengajar, dan status publikasi.',
            'batches' => 'Atur jadwal batch resmi, kuota peserta, biaya, dan metode pelaksanaan.',
            'sessions' => 'Jadwalkan sesi pertemuan dan buka tautan presensi peserta secara berkala.',
            'registrations' => 'Tinjau pendaftaran peserta, status pembayaran, dan persetujuan masuk kelas.',
            'enrollments' => 'Pantau peserta aktif di setiap batch dan terbitkan sertifikat kelulusan.',
            'requests' => 'Kelola permintaan in-house training, daftar minat, dan pesan dari halaman kontak.',
            'lessons' => 'Susun modul materi pembelajaran, dokumen PDF, dan panduan kelas.',
            'assignments' => 'Buat tugas praktik lapangan dan atur tenggat pengumpulan peserta.',
            'submissions' => 'Periksa dan beri nilai hasil pengumpulan tugas peserta.',
            'assessments' => 'Kelola kuis, soal evaluasi daring, dan penilaian praktik.',
            'home-content' => 'Kelola isi setiap section halaman beranda: Katalog, Pendekatan Pembelajaran, In-House, Instruktur, Pengalaman Peserta, dan Kontak.',
            'certificates' => 'Lihat seluruh sertifikat yang telah diterbitkan serta status keabsahannya.',
            'instructors' => 'Kelola profil instruktur, bidang keahlian, pengalaman, dan sertifikasi.',
            'articles' => 'Tulis, sunting, dan publikasikan artikel wawasan industri MIGAS.',
            'testimonials' => 'Kurasi dan publikasikan ulasan terverifikasi dari peserta pelatihan.',
            'faqs' => 'Atur daftar pertanyaan umum yang tampil di halaman informasi website.',
            'settings' => 'Ubah identitas brand, kontak WhatsApp, email, alamat, dan titik peta Google Maps secara langsung.',
            'audit-logs' => 'Pantau jejak aktivitas penting administrator dan sistem keamanan.',
        ];

        return view('admin.shell', [
            'isHomePage' => false,
            'pageTitle' => $pageTitle.' — Admin',
            'section' => $section,
            'sectionTitle' => $pageTitle,
            'sectionDescription' => $sectionDescriptions[$section] ?? '',
            'navigationGroups' => $navigationGroups,
            'pendingTotal' => $pendingRegistrations + $newRequests,
            'user' => request()->user(),
            ...$data,
        ]);
    }
}
