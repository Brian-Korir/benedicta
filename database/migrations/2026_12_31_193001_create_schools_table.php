<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('motto')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('primary_color', 20)->nullable()->default('#0f766e');

            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('website')->nullable();
            $table->string('postal_address')->nullable();
            $table->string('physical_address')->nullable();
            $table->string('county')->nullable();
            $table->string('sub_county')->nullable();
            $table->string('ward')->nullable();
            $table->string('registration_no')->nullable();

            $table->string('curriculum', 10)->default('CBC'); // CBC | CBE | BOTH
            $table->string('school_type', 12)->default('day'); // day | boarding | both
            $table->string('gender_policy', 12)->default('mixed'); // mixed | boys | girls
            $table->string('principal_name')->nullable();
            $table->string('principal_phone', 30)->nullable();

            $table->string('status', 16)->default('active'); // active | suspended | closed
            $table->string('timezone', 64)->default('Africa/Nairobi');
            $table->string('locale', 8)->default('en');
            $table->string('currency', 8)->default('KES');
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status']);
            $table->index(['county']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
