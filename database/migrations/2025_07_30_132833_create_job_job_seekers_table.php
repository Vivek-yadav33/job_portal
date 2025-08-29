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
        Schema::create('job_job_seekers', function (Blueprint $table) {
            $table->id();
           $table->foreignId('job_applications_id')->constrained('job_applications','id')->cascadeOnDelete();
            $table->foreignId('employer_id')->constrained('employers','id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_job_seekers');
    }
};
