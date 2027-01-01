<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('receipt_no', 40);
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedBigInteger('academic_year_id')->nullable();
            $table->unsignedBigInteger('term_id')->nullable();

            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('method', 16)->default('cash'); // cash|mpesa|bank|cheque
            $table->string('reference', 80)->nullable();
            $table->unsignedBigInteger('mpesa_transaction_id')->nullable();
            $table->string('cheque_no', 60)->nullable();
            $table->string('payer_name', 160)->nullable();
            $table->string('payer_phone', 30)->nullable();
            $table->unsignedBigInteger('account_id')->nullable();

            $table->string('status', 16)->default('completed'); // pending|completed|reversed|bounced
            $table->timestamp('reversed_at')->nullable();
            $table->string('reversal_reason', 255)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('received_by')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'receipt_no']);
            $table->index(['school_id', 'method', 'status']);
            $table->index(['student_id']);
            $table->index(['mpesa_transaction_id']);
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->timestamps();

            $table->unique(['payment_id', 'invoice_id']);
            $table->index('invoice_id');
        });

        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('credit_no', 40);
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->unsignedBigInteger('bursary_id')->nullable();

            $table->string('type', 16)->default('credit'); // discount|waiver|bursary|refund|credit
            $table->decimal('amount', 12, 2);
            $table->string('reason', 255)->nullable();
            $table->string('status', 16)->default('applied'); // pending|approved|applied|cancelled
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'credit_no']);
            $table->index(['student_id', 'type']);
        });

        Schema::create('bursaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedBigInteger('academic_year_id')->nullable();
            $table->unsignedBigInteger('term_id')->nullable();

            $table->string('provider', 120); // NG-CDF, Sponsor, County, School...
            $table->string('reference_no', 80)->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('awarded_date');
            $table->string('status', 16)->default('awarded'); // awarded|applied|cancelled
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bursaries');
        Schema::dropIfExists('credit_notes');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('payments');
    }
};
