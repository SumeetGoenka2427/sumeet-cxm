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
        Schema::create('survey_monthly_aggregate_state', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('survey_id');
            $table->string('state', 50)->nullable();
            $table->integer('month');
            $table->integer('year');
            $table->integer('triggered_count')->nullable()->default(0);
            $table->integer('response_count')->nullable()->default(0);
            $table->decimal('response_percentage', 5)->nullable()->default(0);
            $table->decimal('nps_score', 5)->nullable()->default(0);
            $table->integer('promoters')->nullable()->default(0);
            $table->integer('detractors')->nullable()->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_monthly_aggregate_state');
    }
};
