<?php

namespace Database\Seeders;

use App\Models\ParticipantProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) env('MIGAS_ADMIN_EMAIL', 'admin@migastraining.id')));
        $password = (string) env('MIGAS_ADMIN_PASSWORD', 'adminJCP');
        $name = (string) env('MIGAS_ADMIN_NAME', 'Administrator MIGAS');

        $admin = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => 'admin',
                'session_version' => 1,
                'is_active' => true,
            ]
        );

        $admin->update([
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        ParticipantProfile::query()->firstOrCreate(['user_id' => $admin->id]);
    }
}
