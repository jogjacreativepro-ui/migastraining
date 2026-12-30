<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('phone', 40)->nullable();
            $table->string('company', 180)->nullable();
            $table->string('position', 140)->nullable();
            $table->text('address')->nullable();
            $table->string('identity_info', 190)->nullable();
            $table->string('photo_path', 190)->nullable();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['not_required', 'unpaid', 'pending', 'paid'])->default('unpaid');
            $table->decimal('price', 12, 2);
            $table->text('admin_remarks')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'batch_id']);
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->constrained('registrations')->cascadeOnDelete();
            $table->enum('status', ['active', 'completed', 'revoked'])->default('active');
            $table->timestamps();
        });

        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->string('title', 200);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->enum('method', ['online', 'offline', 'hybrid']);
            $table->string('location', 255)->nullable();
            $table->string('meeting_url', 500)->nullable();
            $table->foreignId('instructor_id')->nullable()->constrained('instructors')->nullOnDelete();
            $table->char('attendance_token_hash', 64)->nullable();
            $table->dateTime('attendance_open_at')->nullable();
            $table->dateTime('attendance_close_at')->nullable();
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->string('module_title', 180);
            $table->string('title', 200);
            $table->mediumText('body')->nullable();
            $table->enum('kind', ['reading', 'video', 'pdf', 'presentation', 'practical'])->default('reading');
            $table->string('file_path', 190)->nullable();
            $table->string('file_name', 190)->nullable();
            $table->string('video_url', 500)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('lesson_completions', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->timestamp('completed_at')->useCurrent();

            $table->primary(['user_id', 'lesson_id']);
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('instructions');
            $table->dateTime('due_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('answer')->nullable();
            $table->string('file_path', 190)->nullable();
            $table->string('file_name', 190)->nullable();
            $table->enum('status', ['submitted', 'passed', 'revision'])->default('submitted');
            $table->text('feedback')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            $table->unique(['assignment_id', 'user_id']);
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('training_sessions')->cascadeOnDelete();
            $table->enum('status', ['present', 'late', 'absent', 'excused']);
            $table->dateTime('checked_in_at')->nullable();

            $table->primary(['user_id', 'session_id']);
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('instructions')->nullable();
            $table->enum('kind', ['quiz', 'exam', 'practical'])->default('quiz');
            $table->dateTime('opens_at');
            $table->dateTime('closes_at');
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->decimal('pass_score', 5, 2)->default(70);
            $table->boolean('reveal_answers')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->text('question');
            $table->json('options_json');
            $table->unsignedInteger('correct_option');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('submitted_at')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->boolean('passed')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->unique(['assessment_id', 'user_id']);
        });

        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->foreignId('attempt_id')->constrained('assessment_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('assessment_questions')->cascadeOnDelete();
            $table->unsignedInteger('selected_option')->nullable();

            $table->primary(['attempt_id', 'question_id']);
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained('enrollments')->cascadeOnDelete();
            $table->string('certificate_number', 100)->unique();
            $table->string('participant_name', 160);
            $table->string('program_name', 180);
            $table->char('verification_token', 64)->unique();
            $table->string('file_path', 190);
            $table->foreignId('approved_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('issued_at');
            $table->dateTime('revoked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('detail')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('notification_dispatches', function (Blueprint $table) {
            $table->string('event_key', 180)->primary();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_dispatches');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('assessment_answers');
        Schema::dropIfExists('assessment_attempts');
        Schema::dropIfExists('assessment_questions');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('lesson_completions');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('training_sessions');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('participant_profiles');
    }
};
