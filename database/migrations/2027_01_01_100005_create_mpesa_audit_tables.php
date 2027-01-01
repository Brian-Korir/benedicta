<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Raw + reconciled Daraja transactions (C2B confirmations and STK receipts).
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->cascadeOnDelete();

            $table->string('trans_id', 40);                 // M-Pesa TransID / MpesaReceiptNumber
            $table->string('idempotency_key', 80)->nullable();
            $table->dateTime('trans_time')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('msisdn', 30)->nullable();
            $table->string('bill_ref', 120)->nullable();    // AccountReference / BillRefNumber
            $table->string('first_name', 80)->nullable();
            $table->string('middle_name', 80)->nullable();
            $table->string('last_name', 80)->nullable();
            $table->decimal('org_balance', 14, 2)->nullable();

            $table->string('invoice_no', 40)->nullable();
            $table->string('status', 16)->default('received'); // received|matched|unmatched|ignored|duplicate
            $table->unsignedBigInteger('matched_invoice_id')->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->json('raw')->nullable();

            $table->timestamps();

            $table->unique('trans_id');
            $table->unique('idempotency_key');
            $table->index(['school_id', 'status']);
            $table->index('bill_ref');
            $table->index('matched_invoice_id');
        });

        // Outbound STK Push requests and their async results.
        Schema::create('mpesa_stk_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->cascadeOnDelete();

            $table->string('checkout_request_id', 80);
            $table->string('merchant_request_id', 80)->nullable();
            $table->string('phone', 30);
            $table->decimal('amount', 12, 2);
            $table->string('account_ref', 120)->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();

            $table->string('status', 16)->default('pending'); // pending|success|failed|expired
            $table->string('result_code', 10)->nullable();
            $table->string('result_desc', 255)->nullable();
            $table->string('mpesa_receipt', 40)->nullable();
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->json('raw')->nullable();

            $table->timestamps();

            $table->unique('checkout_request_id');
            $table->index(['school_id', 'status']);
        });

        // Append-only finance/security audit trail.
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('actor_name', 120)->nullable();
            $table->string('action', 80);
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('properties')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->index(['school_id', 'action']);
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('mpesa_stk_requests');
        Schema::dropIfExists('mpesa_transactions');
    }
};
