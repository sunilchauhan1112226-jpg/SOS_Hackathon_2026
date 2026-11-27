<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donor_request_matches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('blood_request_id')->constrained('blood_requests')->cascadeOnDelete();
            $table->foreignId('donor_profile_id')->constrained('donor_profiles')->cascadeOnDelete();

            $table->decimal('match_score', 5, 2)->default(0);
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->string('status')->default('notified'); // notified|accepted|declined|expired|donated

            $table->timestamp('notified_at')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            $table->unique(['blood_request_id', 'donor_profile_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_request_matches');
    }
};
