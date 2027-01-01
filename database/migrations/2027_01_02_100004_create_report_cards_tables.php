<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('generated_by')->nullable();

            $table->decimal('mean_score', 6, 2)->nullable();
            $table->string('overall_level', 4)->nullable(); // EE | ME | AE | BE
            $table->unsignedInteger('attendance_present')->default(0);
            $table->unsignedInteger('attendance_total')->default(0);
            $table->text('teacher_comment')->nullable();
            $table->text('head_comment')->nullable();
            $table->string('status', 12)->default('published'); // draft | published
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'term_id'], 'report_cards_student_term_unique');
            $table->index(['school_id', 'term_id']);
        });

        Schema::create('report_card_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('report_card_id')->constrained('report_cards')->cascadeOnDelete();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_name', 120);
            $table->decimal('score', 6, 2)->nullable();
            $table->string('level', 4)->nullable();
            $table->string('comment', 255)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index('report_card_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_card_subjects');
        Schema::dropIfExists('report_cards');
    }
};
