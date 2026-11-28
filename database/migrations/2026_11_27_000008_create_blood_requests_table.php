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

            $table->string('blood_group', 5); // A+, A-, B+, B-, O+, O-, AB+, AB-
            $table->string('patient_name');
            $table->unsignedTinyInteger('units')->default(1); // 1, 2, 3+
            $table->string('hospital');
            $table->string('contact_phone', 20);
            $table->string('urgency')->default('critical'); // critical|urgent|scheduled
            $table->text('notes')->nullable();
            $table->string('status')->default('open'); // open|fulfilled|cancelled

            $table->timestamps();

            $table->index(['blood_group', 'status']);
            $table->index('requester_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
