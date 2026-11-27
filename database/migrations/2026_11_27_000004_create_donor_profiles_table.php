<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('blood_group', 3);
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();

            $table->date('last_donation_date')->nullable();
            $table->text('medical_notes')->nullable();

            $table->boolean('is_available')->default(true);
            $table->boolean('is_eligible')->default(true);
            $table->unsignedInteger('total_donations')->default(0);

            $table->string('qr_code_path')->nullable();
            $table->string('donor_card_path')->nullable();

            $table->timestamps();

            $table->unique('user_id');
            $table->index('blood_group');
            $table->index(['is_available', 'is_eligible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_profiles');
    }
};
