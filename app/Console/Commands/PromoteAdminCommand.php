<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Console\Command;

class PromoteAdminCommand extends Command
{
    protected $signature = 'migas:promote-admin {email : Email akun terdaftar yang akan dijadikan admin}';

    protected $description = 'Ubah akun peserta aktif menjadi administrator panel admin';

    public function handle(AuditLogger $audit): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $user = User::query()->where('email', $email)->where('is_active', true)->first();

        if (! $user) {
            $this->error('Akun aktif dengan email tersebut tidak ditemukan. Daftar akun melalui website terlebih dahulu.');

            return self::FAILURE;
        }

        $user->update([
            'role' => 'admin',
            'session_version' => $user->session_version + 1,
        ]);

        $audit->log('role.admin', null, $user->id);

        $this->info("Role administrator untuk {$email} diperbarui. Masuk ulang diperlukan.");

        return self::SUCCESS;
    }
}
