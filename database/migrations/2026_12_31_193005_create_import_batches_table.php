<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('type', 30)->default('learners');
            $table->string('original_name')->nullable();
            $table->string('stored_path')->nullable();

            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('updated_count')->default(0);
            $table->unsignedInteger('linked_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);

            $table->json('errors')->nullable(); // up to first N row errors
            $table->json('summary')->nullable();

            $table->string('status', 16)->default('completed'); // processing | completed | failed
            $table->unsignedBigInteger('imported_by')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_batches');
    }
};
