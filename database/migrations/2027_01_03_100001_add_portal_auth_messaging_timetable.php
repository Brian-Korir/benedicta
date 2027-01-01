<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Portal identity links on the existing users table (no hard FK to keep sqlite tests simple).
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->nullable()->after('password')->index(); // admin|bursar|teacher|parent|student
            $table->unsignedBigInteger('school_id')->nullable()->after('role')->index();
            $table->unsignedBigInteger('teacher_id')->nullable()->after('school_id');
            $table->unsignedBigInteger('guardian_id')->nullable()->after('teacher_id');
            $table->unsignedBigInteger('student_id')->nullable()->after('guardian_id');
            $table->string('phone', 30)->nullable()->after('student_id');
            $table->string('status', 16)->default('active')->after('phone');
        });

        // Lightweight teacher <-> parent messaging.
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('guardian_id')->nullable()->constrained('guardians')->nullOnDelete();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('sender_role', 16)->default('parent'); // parent|teacher|admin
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->string('recipient_role', 16)->default('teacher');
            $table->string('subject', 160)->nullable();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'guardian_id']);
            $table->index(['school_id', 'teacher_id']);
            $table->index(['student_id']);
        });

        // Weekly timetable entries for a class.
        Schema::create('timetable_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->unsignedTinyInteger('day_of_week'); // 1=Mon ... 7=Sun
            $table->string('start_time', 8);
            $table->string('end_time', 8);
            $table->string('room', 40)->nullable();
            $table->string('type', 16)->default('lesson'); // lesson|break|lunch|games
            $table->timestamps();

            $table->index(['class_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetable_entries');
        Schema::dropIfExists('messages');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'school_id', 'teacher_id', 'guardian_id', 'student_id', 'phone', 'status']);
        });
    }
};
