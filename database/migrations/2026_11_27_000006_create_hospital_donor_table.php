<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospital_donor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hospital_profile_id')
                  ->constrained('hospital_profiles')
                  ->cascadeOnDelete();

            $table->foreignId('donor_profile_id')
                  ->constrained('donor_profiles')
                  ->cascadeOnDelete();

            $table->string('relationship_type')->default('affiliated'); // affiliated|preferred|regular
            $table->string('status')->default('pending');               // pending|accepted|declined
            $table->string('initiated_by')->default('hospital');        // hospital|donor

            $table->text('notes')->nullable();
            $table->timestamp('last_contacted_at')->nullable();

            $table->timestamps();

            $table->unique(['hospital_profile_id', 'donor_profile_id']);
            $table->index(['status', 'relationship_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_donor');
    }
};
