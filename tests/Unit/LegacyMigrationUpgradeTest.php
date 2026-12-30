<?php

use App\Models\TrainingProgram;
use App\Models\User;
use App\Notifications\PortalNotice;
use Database\Seeders\TrainingCatalogSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

uses(TestCase::class);

it('upgrades a legacy php-native database schema without losing existing data', function () {
    $tempDb = tempnam(sys_get_temp_dir(), 'migas_legacy_');
    expect($tempDb)->not->toBeFalse();

    $previousDefault = config('database.default');

    config([
        'database.connections.legacy_upgrade' => [
            'driver' => 'sqlite',
            'database' => $tempDb,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ],
        'database.default' => 'legacy_upgrade',
    ]);
    DB::setDefaultConnection('legacy_upgrade');
    DB::purge('legacy_upgrade');

    try {
        // Replicate legacy PHP-native schema (no Laravel migrations table).
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 160);
            $table->string('email', 190)->unique();
            $table->string('password_hash', 255);
            $table->string('role', 20)->default('participant');
            $table->integer('session_version')->default(1);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->dateTime('expires_at');
            $table->dateTime('used_at')->nullable();
        });

        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->unsignedSmallInteger('sort_order');
            $table->string('title', 180);
            $table->string('subtitle', 255);
            $table->string('category', 80);
            $table->text('description');
            $table->string('image', 500);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('program_details', function (Blueprint $table) {
            $table->string('program_slug', 100)->primary();
            $table->string('level', 80)->nullable();
            $table->string('duration', 100)->nullable();
            $table->string('method', 20)->nullable();
            $table->text('objectives')->nullable();
            $table->text('curriculum')->nullable();
            $table->text('requirements')->nullable();
            $table->text('audience')->nullable();
        });

        Schema::create('training_batches', function (Blueprint $table) {
            $table->id();
            $table->string('program_slug', 100);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('delivery_format', 80);
            $table->string('location', 180)->nullable();
            $table->string('status', 20)->default('proposed');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('batch_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_id')->primary();
            $table->unsignedInteger('capacity')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('method', 20)->nullable();
            $table->text('payment_instructions')->nullable();
            $table->text('equipment')->nullable();
            $table->text('practical_info')->nullable();
        });

        Schema::create('training_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_type', 30);
            $table->string('full_name', 160);
            $table->string('organization', 180)->nullable();
            $table->string('contact', 190);
            $table->string('program_slug', 100)->nullable();
            $table->string('schedule_location', 255)->nullable();
            $table->string('sector_program', 255)->nullable();
            $table->unsignedInteger('participants')->nullable();
            $table->text('preferences')->nullable();
            $table->text('learning_goal')->nullable();
            $table->text('session_topic')->nullable();
            $table->tinyInteger('privacy_consent')->default(0);
            $table->string('status', 20)->default('new');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->text('bio');
            $table->text('expertise')->nullable();
            $table->text('experience')->nullable();
            $table->text('certifications')->nullable();
            $table->text('training_history')->nullable();
            $table->string('photo', 500)->nullable();
            $table->tinyInteger('is_published')->default(0);
        });

        Schema::create('program_instructors', function (Blueprint $table) {
            $table->string('program_slug', 100);
            $table->unsignedBigInteger('instructor_id');
            $table->primary(['program_slug', 'instructor_id']);
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 140)->unique();
            $table->string('title', 200);
            $table->string('category', 80);
            $table->text('excerpt')->nullable();
            $table->mediumText('body');
            $table->string('image', 500)->nullable();
            $table->dateTime('published_at')->nullable();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('organization', 180)->nullable();
            $table->text('quote');
            $table->tinyInteger('is_published')->default(0);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 255);
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('is_published')->default(0);
        });

        Schema::create('participant_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->string('phone', 40)->nullable();
            $table->string('company', 180)->nullable();
            $table->string('position', 140)->nullable();
            $table->text('address')->nullable();
            $table->string('identity_info', 190)->nullable();
            $table->string('photo_path', 190)->nullable();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('batch_id');
            $table->string('status', 30)->default('pending');
            $table->string('payment_status', 30)->default('unpaid');
            $table->decimal('price', 12, 2);
            $table->text('admin_remarks')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('registration_id')->unique();
            $table->string('status', 30)->default('active');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->text('body');
            $table->string('destination', 30)->default('overview');
            $table->dateTime('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action', 100);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('detail')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('notification_dispatches', function (Blueprint $table) {
            $table->string('event_key', 180)->primary();
            $table->timestamp('created_at')->useCurrent();
        });

        // Insert sample legacy production rows.
        $legacyPasswordHash = password_hash('legacySecret123', PASSWORD_BCRYPT);
        $userId = DB::table('users')->insertGetId([
            'full_name' => 'Admin Lama VPS',
            'email' => 'admin-vps@migastraining.id',
            'password_hash' => $legacyPasswordHash,
            'role' => 'admin',
            'session_version' => 2,
            'is_active' => 1,
        ]);

        DB::table('training_programs')->insert([
            'slug' => 'rcm',
            'sort_order' => 1,
            'title' => 'RCM Custom VPS',
            'subtitle' => 'Reliability Centered Maintenance',
            'category' => 'Reliability',
            'description' => 'Deskripsi khusus di VPS.',
            'image' => 'assets/images/troubleshooting-training.png',
            'is_active' => 1,
        ]);

        DB::table('training_requests')->insert([
            'request_type' => 'inhouse',
            'full_name' => 'Budi Santoso',
            'organization' => 'PT Energi Nusantara',
            'contact' => 'budi@example.com',
            'privacy_consent' => 1,
            'status' => 'new',
        ]);

        DB::table('notifications')->insert([
            'user_id' => $userId,
            'title' => 'Selamat datang',
            'body' => 'Notifikasi lama dari portal PHP.',
            'destination' => 'overview',
            'read_at' => null,
        ]);

        // Run production deploy migration + catalog seeder.
        $migrateExit = Artisan::call('migrate', [
            '--database' => 'legacy_upgrade',
            '--force' => true,
        ]);
        expect($migrateExit)->toBe(0);

        $seedExit = Artisan::call('db:seed', [
            '--database' => 'legacy_upgrade',
            '--class' => TrainingCatalogSeeder::class,
            '--force' => true,
        ]);
        expect($seedExit)->toBe(0);

        // Verify legacy user columns migrated & password still works.
        $upgradedUser = User::query()->where('email', 'admin-vps@migastraining.id')->firstOrFail();
        expect($upgradedUser->name)->toBe('Admin Lama VPS')
            ->and(Hash::check('legacySecret123', $upgradedUser->password))->toBeTrue()
            ->and($upgradedUser->isAdmin())->toBeTrue();

        // Verify legacy notifications migrated into Laravel UUID notifications table.
        $notices = $upgradedUser->notifications()->get();
        expect($notices)->toHaveCount(1)
            ->and($notices->first()->type)->toBe(PortalNotice::class)
            ->and($notices->first()->data)->toMatchArray([
                'title' => 'Selamat datang',
                'body' => 'Notifikasi lama dari portal PHP.',
                'destination' => 'overview',
            ]);

        // Verify password_reset_tokens upgraded to Laravel schema.
        expect(Schema::hasColumns('password_reset_tokens', ['email', 'token', 'created_at']))->toBeTrue();

        // Verify timestamps added to legacy tables and existing rows preserved.
        foreach (['training_requests', 'program_details', 'batch_settings', 'instructors', 'articles', 'testimonials', 'faqs', 'participant_profiles', 'enrollments'] as $table) {
            expect(Schema::hasColumns($table, ['created_at', 'updated_at']))->toBeTrue();
        }
        expect(DB::table('training_requests')->where('full_name', 'Budi Santoso')->exists())->toBeTrue();

        // Verify seeder preserved existing customized program while adding missing defaults.
        expect(TrainingProgram::query()->where('slug', 'rcm')->value('title'))->toBe('RCM Custom VPS')
            ->and(TrainingProgram::query()->count())->toBe(8);

        // Verify new Laravel infrastructure tables exist and /health succeeds.
        foreach (['sessions', 'cache', 'cache_locks', 'jobs', 'site_settings', 'migrations'] as $table) {
            expect(Schema::hasTable($table))->toBeTrue();
        }

        $this->get('/health')->assertOk()->assertSeeText('ok');
    } finally {
        DB::disconnect('legacy_upgrade');
        config(['database.default' => $previousDefault]);
        DB::setDefaultConnection($previousDefault);
        @unlink($tempDb);
    }
});
