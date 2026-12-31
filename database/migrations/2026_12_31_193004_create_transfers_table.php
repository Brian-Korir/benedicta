<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();

            $table->string('type', 16)->default('internal'); // internal | outgoing | incoming
            $table->date('transfer_date');

            $table->foreignId('from_class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('to_class_id')->nullable()->constrained('classes')->nullOnDelete();

            $table->string('from_school_name', 160)->nullable();
            $table->string('to_school_name', 160)->nullable();

            $table->string('reason', 255)->nullable();
            $table->string('reference_no', 60)->nullable();
            $table->string('status', 16)->default('completed'); // pending | completed | cancelled
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['school_id', 'type']);
            $table->index(['school_id', 'transfer_date']);
            $table->index(['student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
