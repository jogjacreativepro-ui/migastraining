<?php

namespace App\Http\Controllers;

use App\Enums\TrainingRequestStatus;
use App\Enums\TrainingRequestType;
use App\Models\TrainingProgram;
use App\Models\TrainingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class TrainingRequestController extends Controller
{
    public function create(Request $request): View
    {
        $requestedType = (string) $request->query('type', 'public');
        $type = in_array($requestedType, ['public', 'inhouse', 'guest-lecture'], true)
            ? $requestedType
            : 'public';

        return view('pages.contact', [
            'pageTitle' => match ($type) {
                'inhouse' => 'Ajukan Pelatihan In-House',
                'guest-lecture' => 'Ajukan Guest Lecture',
                default => 'Kirim Daftar Minat Pelatihan',
            },
            'type' => $type,
            'selectedProgram' => (string) $request->query('program', ''),
            'availablePrograms' => TrainingProgram::query()->active()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $requestedType = (string) $request->query('type', $request->input('request_type', 'public'));
        $type = in_array($requestedType, ['public', 'inhouse', 'guest-lecture'], true)
            ? $requestedType
            : 'public';

        if ((string) $request->input('request_type') !== $type) {
            return back()->withInput()->withErrors(['request_type' => 'Jenis permintaan tidak valid. Muat ulang halaman dan coba lagi.']);
        }

        if (filled($request->input('website'))) {
            return back()->withErrors(['form' => 'Permintaan tidak dapat diproses.']);
        }

        $isInHouse = $type === 'inhouse';
        $isGuest = $type === 'guest-lecture';
        $programSlugs = TrainingProgram::query()->active()->pluck('slug')->all();

        $nameField = ($isInHouse || $isGuest) ? 'contact_name' : 'name';

        $rules = [
            $nameField => ['required', 'string', 'max:160'],
            'organization' => [($isInHouse || $isGuest) ? 'required' : 'nullable', 'string', 'max:180'],
            'contact' => [
                'required',
                'string',
                'max:190',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $val = trim((string) $value);
                    $isEmail = filter_var($val, FILTER_VALIDATE_EMAIL) !== false;
                    $isPhone = preg_match('/^[+0-9() .-]{8,30}$/', $val) === 1;
                    if (! $isEmail && ! $isPhone) {
                        $fail('Isi email yang valid atau nomor WhatsApp yang dapat dihubungi.');
                    }
                },
            ],
            'privacy_consent' => ['accepted'],
        ];

        if ($isInHouse) {
            $rules['sector_program'] = ['required', 'string', 'max:255'];
            $rules['participants'] = ['required', 'integer', 'min:1', 'max:100000'];
            $rules['preferences'] = ['nullable', 'string', 'max:5000'];
            $rules['learning_goal'] = ['required', 'string', 'max:10000'];
        } elseif ($isGuest) {
            $rules['session_topic'] = ['required', 'string', 'max:10000'];
            $rules['preferences'] = ['nullable', 'string', 'max:5000'];
        } else {
            $rules['program'] = ['required', 'in:'.implode(',', $programSlugs)];
            $rules['schedule_location'] = ['nullable', 'string', 'max:255'];
        }

        $messages = [
            $nameField.'.required' => 'Nama wajib diisi dan maksimal 160 karakter.',
            'organization.required' => 'Nama perusahaan atau institusi wajib diisi.',
            'program.required' => 'Pilih salah satu program yang tersedia.',
            'program.in' => 'Pilih salah satu program yang tersedia.',
            'sector_program.required' => 'Sektor/program wajib diisi.',
            'learning_goal.required' => 'Tujuan belajar wajib diisi.',
            'participants.required' => 'Jumlah peserta wajib diisi.',
            'participants.min' => 'Jumlah peserta harus berupa angka minimal 1.',
            'session_topic.required' => 'Topik dan tujuan sesi wajib diisi.',
            'privacy_consent.accepted' => 'Persetujuan penggunaan data wajib dicentang.',
        ];

        $validated = Validator::make($request->all(), $rules, $messages)->validate();

        $trainingRequest = TrainingRequest::create([
            'request_type' => TrainingRequestType::from($type),
            'full_name' => trim((string) $validated[$nameField]),
            'organization' => filled($validated['organization'] ?? null) ? trim((string) $validated['organization']) : null,
            'contact' => trim((string) $validated['contact']),
            'program_slug' => $validated['program'] ?? null,
            'schedule_location' => filled($validated['schedule_location'] ?? null) ? trim((string) $validated['schedule_location']) : null,
            'sector_program' => filled($validated['sector_program'] ?? null) ? trim((string) $validated['sector_program']) : null,
            'participants' => isset($validated['participants']) ? (int) $validated['participants'] : null,
            'preferences' => filled($validated['preferences'] ?? null) ? trim((string) $validated['preferences']) : null,
            'learning_goal' => filled($validated['learning_goal'] ?? null) ? trim((string) $validated['learning_goal']) : null,
            'session_topic' => filled($validated['session_topic'] ?? null) ? trim((string) $validated['session_topic']) : null,
            'privacy_consent' => true,
            'status' => TrainingRequestStatus::New,
        ]);

        $programTitle = $trainingRequest->program_slug
            ? (TrainingProgram::query()->where('slug', $trainingRequest->program_slug)->value('title') ?? $trainingRequest->program_slug)
            : null;

        $whatsappMessage = $this->buildWhatsappMessage($trainingRequest, $programTitle);
        $whatsappUrl = config('migas.whatsapp_url').'?text='.rawurlencode($whatsappMessage);

        return redirect()
            ->route('contact', ['type' => $type])
            ->with('request_success', 'Permintaan berhasil dicatat. Silakan lanjutkan pengiriman pesan ke WhatsApp Admin menggunakan template yang sudah terisi.')
            ->with('whatsapp_url', $whatsappUrl)
            ->with('whatsapp_message', $whatsappMessage);
    }

    private function buildWhatsappMessage(TrainingRequest $entry, ?string $programTitle): string
    {
        $lines = match ($entry->request_type) {
            TrainingRequestType::InHouse => array_filter([
                'Halo Admin MIGAS Training,',
                '',
                'Saya ingin mengajukan kebutuhan *Pelatihan In-House* dengan data berikut:',
                '• Nama PIC: '.$entry->full_name,
                '• Perusahaan/Institusi: '.$entry->organization,
                '• Kontak: '.$entry->contact,
                '• Sektor & Program: '.$entry->sector_program,
                '• Jumlah Peserta: '.$entry->participants.' orang',
                $entry->preferences ? '• Preferensi Lokasi/Format/Waktu: '.$entry->preferences : null,
                '• Kebutuhan & Tujuan Belajar: '.$entry->learning_goal,
                '',
                'Mohon tindak lanjut untuk diskusi silabus dan proposal. Terima kasih.',
            ], fn ($line) => $line !== null),
            TrainingRequestType::GuestLecture => array_filter([
                'Halo Admin MIGAS Training,',
                '',
                'Saya ingin mengajukan permintaan *Guest Lecture* dengan data berikut:',
                '• Nama PIC: '.$entry->full_name,
                '• Institusi/Asosiasi: '.$entry->organization,
                '• Kontak: '.$entry->contact,
                '• Topik & Tujuan Sesi: '.$entry->session_topic,
                $entry->preferences ? '• Perkiraan Peserta & Waktu: '.$entry->preferences : null,
                '',
                'Mohon informasi ketersediaan jadwal narasumber. Terima kasih.',
            ], fn ($line) => $line !== null),
            default => array_filter([
                'Halo Admin MIGAS Training,',
                '',
                'Saya ingin mengajukan pendaftaran / daftar minat *Public Training* dengan data berikut:',
                '• Nama: '.$entry->full_name,
                $entry->organization ? '• Perusahaan/Institusi: '.$entry->organization : null,
                '• Kontak: '.$entry->contact,
                '• Program: '.($programTitle ?? '-'),
                $entry->schedule_location ? '• Jadwal/Lokasi diminati: '.$entry->schedule_location : null,
                '',
                'Mohon informasi jadwal resmi dan rincian selanjutnya. Terima kasih.',
            ], fn ($line) => $line !== null),
        };

        return implode("\n", $lines);
    }
}
