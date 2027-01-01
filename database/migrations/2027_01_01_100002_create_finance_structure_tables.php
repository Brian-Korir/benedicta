<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lightweight chart of accounts (income / asset accounts for posting).
        Schema::create('finance_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name', 120);
            $table->string('type', 16)->default('income'); // asset | liability | income | expense
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
        });

        // A fee structure is per academic year + term + grade (grade null = whole-school default).
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->nullable()->constrained('terms')->nullOnDelete();
            $table->foreignId('grade_level_id')->nullable()->constrained('grade_levels')->nullOnDelete();

            $table->string('name', 160);
            $table->string('code', 40)->nullable();
            $table->string('currency', 8)->default('KES');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'academic_year_id', 'term_id']);
            $table->index(['school_id', 'grade_level_id']);
        });

        Schema::create('fee_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('fee_structure_id')->constrained('fee_structures')->cascadeOnDelete();
            $table->foreignId('account_id')->nullable()->constrained('finance_accounts')->nullOnDelete();

            $table->string('name', 120);
            $table->string('code', 40)->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('frequency', 16)->default('per_term'); // per_term | annual | one_time
            $table->boolean('is_optional')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['fee_structure_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_items');
        Schema::dropIfExists('fee_structures');
        Schema::dropIfExists('finance_accounts');
    }
};
