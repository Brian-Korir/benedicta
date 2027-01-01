<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per outbound/in-app alert attempt (the delivery + audit log).
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();

            $table->string('event', 30)->index();      // absence|payment|result|notice
            $table->string('channel', 12)->index();    // sms|email|in_app
            $table->string('recipient_type', 16)->nullable(); // guardian|user|teacher
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('address', 160)->nullable(); // phone or email

            $table->string('subject', 160)->nullable();
            $table->text('body');
            $table->string('status', 12)->default('queued')->index(); // queued|sent|failed|skipped
            $table->string('provider', 30)->nullable();               // africastalking|smtp|log|database
            $table->string('provider_message_id', 120)->nullable();

            $table->unsignedInteger('segments')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->text('error')->nullable();

            $table->string('idempotency_key', 160)->nullable()->index();
            $table->string('related_type', 120)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->unsignedBigInteger('sent_by')->nullable();

            $table->timestamps();

            $table->index(['school_id', 'event']);
            $table->index(['school_id', 'channel', 'status']);
        });

        // Per-user in-app alerts powering the bell + alerts centre.
        Schema::create('in_app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->string('event', 30)->default('notice');
            $table->string('title', 160);
            $table->text('body')->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('action_url', 255)->nullable();
            $table->string('related_type', 120)->nullable();
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('in_app_notifications');
        Schema::dropIfExists('notification_logs');
    }
};
