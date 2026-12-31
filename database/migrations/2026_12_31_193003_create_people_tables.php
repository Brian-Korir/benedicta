<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Parents / guardians (school-scoped). One guardian can link to several siblings.
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->index();

            $table->string('first_name', 80);
            $table->string('middle_name', 80)->nullable();
            $table->string('last_name', 80);
            $table->string('phone', 30)->nullable();
            $table->string('alt_phone', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('national_id', 40)->nullable();

            $table->string('relationship', 30)->default('Parent'); // Father/Mother/Guardian/Sponsor...
            $table->string('occupation', 120)->nullable();
            $table->string('employer', 160)->nullable();
            $table->string('address', 200)->nullable();

            $table->boolean('is_primary')->default(true);
            $table->boolean('receives_sms')->default(true);
            $table->boolean('receives_email')->default(true);
            $table->string('status', 16)->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'phone']);
            $table->index(['school_id', 'last_name']);
        });

        // Learners
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->index(); // Grade 7+ login (later)
            $table->uuid('uuid')->unique();

            $table->string('admission_no', 40);
            $table->string('upi_no', 40)->nullable(); // NEMIS/KEMIS Unique Personal Identifier

            $table->string('first_name', 80);
            $table->string('middle_name', 80)->nullable();
            $table->string('last_name', 80);
            $table->string('gender', 10); // Male | Female
            $table->date('date_of_birth');
            $table->string('birth_certificate_no', 40)->nullable();
            $table->string('nationality', 60)->default('Kenyan');
            $table->string('county', 80)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('photo_path')->nullable();

            $table->string('blood_group', 8)->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_notes')->nullable();
            $table->boolean('has_special_needs')->default(false);
            $table->string('special_needs_note', 255)->nullable();

            $table->date('admission_date');
            $table->unsignedBigInteger('admission_grade_id')->nullable();
            $table->foreign('admission_grade_id')->references('id')->on('grade_levels')->nullOnDelete();

            $table->foreignId('current_class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('boarding_status', 12)->default('day'); // day | boarding
            $table->string('previous_school', 160)->nullable();

            $table->string('status', 20)->default('active'); // active | transferred_out | graduated | expelled | archived
            $table->string('status_reason', 255)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'admission_no'], 'students_school_admission_unique');
            $table->unique(['school_id', 'upi_no'], 'students_school_upi_unique');
            $table->index(['school_id', 'status']);
            $table->index(['school_id', 'current_class_id']);
            $table->index(['school_id', 'last_name', 'first_name']);
        });

        // Many-to-many learner <-> guardian (siblings share a guardian row)
        Schema::create('student_guardian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->constrained('guardians')->cascadeOnDelete();

            $table->string('relationship', 30)->nullable();
            $table->boolean('is_primary_contact')->default(false);
            $table->boolean('is_emergency_contact')->default(true);
            $table->boolean('can_pickup')->default(true);
            $table->boolean('can_view_academics')->default(true);
            $table->boolean('can_view_finance')->default(true);
            $table->boolean('receives_sms')->default(true);
            $table->boolean('receives_email')->default(true);

            $table->timestamps();

            $table->unique(['student_id', 'guardian_id'], 'student_guardian_unique');
            $table->index(['school_id']);
            $table->index(['guardian_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_guardian');
        Schema::dropIfExists('students');
        Schema::dropIfExists('guardians');
    }
};
