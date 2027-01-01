<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->foreignId('strand_id')->nullable()->constrained('strands')->nullOnDelete();
            $table->foreignId('sub_strand_id')->nullable()->constrained('sub_strands')->nullOnDelete();

            $table->string('title', 160);
            $table->string('type', 24)->default('formative'); // formative | summative | project | opener | midterm | endterm
            $table->date('assessment_date');
            $table->decimal('max_score', 6, 2)->default(100);
            $table->string('status', 12)->default('draft'); // draft | published
            $table->timestamps();
            $table->softDeletes();

            $table->index(['class_id', 'subject_id']);
            $table->index(['strand_id', 'sub_strand_id']);
        });

        Schema::create('assessment_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->decimal('score', 6, 2)->nullable();
            $table->string('level', 4)->nullable(); // EE | ME | AE | BE
            $table->string('comment', 255)->nullable();
            $table->unsignedBigInteger('assessed_by')->nullable();
            $table->timestamps();

            $table->unique(['assessment_id', 'student_id']);
            $table->index('student_id');
        });

        Schema::create('homework', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->string('title', 160);
            $table->text('instructions')->nullable();
            $table->date('assigned_date');
            $table->date('due_date')->nullable();
            $table->string('attachment_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['class_id', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homework');
        Schema::dropIfExists('assessment_scores');
        Schema::dropIfExists('assessments');
    }
};
