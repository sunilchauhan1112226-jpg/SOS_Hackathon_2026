<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('hospital_id')->nullable()
                ->constrained('hospital_profiles')->nullOnDelete();

            $table->string('patient_name');
            $table->string('blood_group', 3);
            $table->unsignedInteger('units_needed');
            $table->string('urgency')->default('medium'); // low|medium|high|critical

            $table->date('needed_by_date');
            $table->string('city');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('hospital_name_free_text')->nullable();
            $table->string('contact_phone');
            $table->text('notes')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('matched_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'blood_group']);
            $table->index('city');
            $table->index('needed_by_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
