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
        Schema::table('applied_jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('job_application_id')->nullable()->change();
         $table->foreign('job_application_id')
                  ->references('id')
                  ->on('job_applications')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applied_jobs', function (Blueprint $table) {
            //
            $table->dropColumn('job_application_id');
            $table->dropForeign('job_application_id');
        });
    }
};
