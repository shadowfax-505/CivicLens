<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('agency_name')->nullable();
            $table->string('district');
            $table->string('upazila')->nullable();
            $table->unsignedBigInteger('budget_amount')->nullable();
            $table->string('currency', 10)->default('BDT');
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->decimal('official_progress', 5, 2)->default(0);
            $table->decimal('citizen_verified_progress', 5, 2)->default(0);
            $table->string('status')->default('planning');
            $table->string('risk_level', 20)->default('Low');
            $table->json('suspicious_flags')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};