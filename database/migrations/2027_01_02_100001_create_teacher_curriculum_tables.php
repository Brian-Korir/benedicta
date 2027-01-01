<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Teachers / staff who use the teacher portal (auth arrives later).
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('staff_no', 40)->nullable();
            $table->string('first_name', 80);
            $table->string('middle_name', 80)->nullable();
            $table->string('last_name', 80);
            $table->string('gender', 10)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('tsc_number', 60)->nullable();
            $table->string('designation', 120)->nullable();
            $table->string('status', 16)->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'staff_no']);
            $table->index(['school_id', 'last_name']);
        });

        // CBC learning areas / subjects offered by the school.
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 120);
            $table->string('short_name', 40)->nullable();
            $table->boolean('is_learning_area')->default(false);
            $table->string('category', 16)->default('compulsory'); // compulsory | elective
            $table->string('pathway', 40)->nullable();
            $table->string('color', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
        });

        // Which teacher teaches which subject in which class.
        Schema::create('class_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->unsignedSmallInteger('lessons_per_week')->default(0);
            $table->timestamps();

            $table->unique(['class_id', 'subject_id']);
            $table->index(['teacher_id']);
        });

        // CBC curriculum: strand -> sub-strand (grade-specific content).
        Schema::create('strands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('grade_level_id')->nullable()->constrained('grade_levels')->nullOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('name', 160);
            $table->unsignedInteger('sequence')->default(0);
            $table->timestamps();

            $table->index(['subject_id', 'grade_level_id']);
        });

        Schema::create('sub_strands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('strand_id')->constrained('strands')->cascadeOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('name', 160);
            $table->unsignedInteger('sequence')->default(0);
            $table->timestamps();

            $table->index('strand_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_strands');
        Schema::dropIfExists('strands');
        Schema::dropIfExists('class_subjects');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('teachers');
    }
};
