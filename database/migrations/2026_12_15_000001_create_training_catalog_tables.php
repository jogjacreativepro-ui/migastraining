<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('training_programs')) {
            Schema::create('training_programs', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 100)->unique();
                $table->unsignedSmallInteger('sort_order')->default(1);
                $table->string('title', 180);
                $table->string('subtitle', 255);
                $table->string('category', 80);
                $table->text('description');
                $table->string('image', 500);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        } else {
            $this->ensureTimestamps('training_programs');
        }

        if (! Schema::hasTable('program_details')) {
            Schema::create('program_details', function (Blueprint $table) {
                $table->string('program_slug', 100)->primary();
                $table->string('level', 80)->nullable();
                $table->string('duration', 100)->nullable();
                $table->enum('method', ['online', 'offline', 'hybrid'])->nullable();
                $table->text('objectives')->nullable();
                $table->text('curriculum')->nullable();
                $table->text('requirements')->nullable();
                $table->text('audience')->nullable();
                $table->timestamps();

                $table->foreign('program_slug')
                    ->references('slug')
                    ->on('training_programs')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        } else {
            $this->ensureTimestamps('program_details');
        }

        if (! Schema::hasTable('training_batches')) {
            Schema::create('training_batches', function (Blueprint $table) {
                $table->id();
                $table->string('program_slug', 100);
                $table->date('start_date');
                $table->date('end_date');
                $table->string('delivery_format', 80);
                $table->string('location', 180)->nullable();
                $table->enum('status', ['proposed', 'confirmed', 'closed'])->default('proposed');
                $table->timestamps();

                $table->unique(['program_slug', 'start_date', 'end_date']);
                $table->index(['status', 'start_date']);
                $table->foreign('program_slug')
                    ->references('slug')
                    ->on('training_programs')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        } else {
            $this->ensureTimestamps('training_batches');
        }

        if (! Schema::hasTable('batch_settings')) {
            Schema::create('batch_settings', function (Blueprint $table) {
                $table->foreignId('batch_id')->primary()->constrained('training_batches')->cascadeOnDelete();
                $table->unsignedInteger('capacity')->nullable();
                $table->dateTime('registration_deadline')->nullable();
                $table->decimal('price', 12, 2)->nullable();
                $table->enum('method', ['online', 'offline', 'hybrid'])->nullable();
                $table->text('payment_instructions')->nullable();
                $table->text('equipment')->nullable();
                $table->text('practical_info')->nullable();
                $table->timestamps();
            });
        } else {
            $this->ensureTimestamps('batch_settings');
        }

        if (! Schema::hasTable('training_requests')) {
            Schema::create('training_requests', function (Blueprint $table) {
                $table->id();
                $table->enum('request_type', ['public', 'inhouse', 'guest-lecture']);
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
                $table->boolean('privacy_consent')->default(false);
                $table->enum('status', ['new', 'in_review', 'contacted', 'closed'])->default('new');
                $table->timestamps();

                $table->index(['status', 'created_at']);
                $table->index(['request_type', 'created_at']);
            });
        } else {
            $this->ensureTimestamps('training_requests');
        }
    }

    private function ensureTimestamps(string $tableName): void
    {
        $missingCreatedAt = ! Schema::hasColumn($tableName, 'created_at');
        $missingUpdatedAt = ! Schema::hasColumn($tableName, 'updated_at');

        if (! $missingCreatedAt && ! $missingUpdatedAt) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($missingCreatedAt, $missingUpdatedAt) {
            if ($missingCreatedAt) {
                $table->timestamp('created_at')->nullable();
            }
            if ($missingUpdatedAt) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_requests');
        Schema::dropIfExists('batch_settings');
        Schema::dropIfExists('training_batches');
        Schema::dropIfExists('program_details');
        Schema::dropIfExists('training_programs');
    }
};
