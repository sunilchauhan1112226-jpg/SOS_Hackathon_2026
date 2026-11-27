<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('blood_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('match_id')->nullable()
                  ->constrained('donor_request_matches')->nullOnDelete();
            $table->foreignId('hospital_id')->nullable()
                  ->constrained('hospital_profiles')->nullOnDelete();

            $table->dateTime('donated_at');
            $table->unsignedInteger('units_donated')->default(1);
            $table->string('blood_group', 3); // snapshot at time of donation
            $table->decimal('hemoglobin_level', 4, 2)->nullable();
            $table->text('notes')->nullable();

            $table->string('certificate_number')->nullable()->unique();
            $table->string('certificate_path')->nullable();

            $table->foreignId('verified_by')->nullable()
                  ->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('donated_at');
            $table->index('blood_group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
