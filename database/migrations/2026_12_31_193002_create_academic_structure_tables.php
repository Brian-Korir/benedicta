<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Academic years (school-scoped)
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 9); // e.g. 2026
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('status', 12)->default('active'); // planning | active | closed
            $table->timestamps();

            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'is_current']);
        });

        // National CBC/CBE grade catalogue (global reference data)
        Schema::create('grade_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 8)->unique(); // PP1, PP2, G1..G12
            $table->string('name', 40);
            $table->string('stage', 24); // pre_primary | lower_primary | upper_primary | junior_secondary | senior_secondary
            $table->unsignedTinyInteger('sequence');
            $table->string('curriculum', 8)->default('CBC');
            $table->unsignedTinyInteger('min_age')->nullable();
            $table->unsignedTinyInteger('max_age')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['stage', 'sequence']);
        });

        // Streams (school-defined: A/B/C, East/West...)
        Schema::create('streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 40);
            $table->string('code', 10)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'name']);
        });

        // Classes = a grade + stream section for a specific academic year
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('grade_level_id')->constrained('grade_levels')->restrictOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();

            $table->string('name', 60); // e.g. Grade 7A
            $table->string('class_teacher_name', 120)->nullable(); // becomes staff_id when staff module lands
            $table->string('room', 40)->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 12)->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'academic_year_id', 'name'], 'classes_year_name_unique');
            $table->index(['school_id', 'grade_level_id']);
            $table->index(['school_id', 'stream_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
        Schema::dropIfExists('streams');
        Schema::dropIfExists('grade_levels');
        Schema::dropIfExists('academic_years');
    }
};
