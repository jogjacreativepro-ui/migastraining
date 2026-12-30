<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->text('bio');
            $table->text('expertise')->nullable();
            $table->text('experience')->nullable();
            $table->text('certifications')->nullable();
            $table->text('training_history')->nullable();
            $table->string('photo', 500)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('program_instructors', function (Blueprint $table) {
            $table->string('program_slug', 100);
            $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();

            $table->primary(['program_slug', 'instructor_id']);
            $table->foreign('program_slug')
                ->references('slug')
                ->on('training_programs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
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
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('organization', 180)->nullable();
            $table->text('quote');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 255);
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('program_instructors');
        Schema::dropIfExists('instructors');
    }
};
