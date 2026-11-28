<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receiver_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('organization_name')->nullable();
            $table->text('address')->nullable();
            $table->string('preferred_contact_method')->default('phone'); // phone|email|sms
            $table->unsignedInteger('total_requests')->default(0);
            $table->unsignedInteger('total_fulfilled')->default(0);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique('user_id');
            $table->index('organization_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receiver_profiles');
    }
};
