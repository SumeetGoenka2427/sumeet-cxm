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
        Schema::create('questions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('survey_page_id')->nullable();
            $table->integer('page_number')->nullable();
            $table->integer('survey_id');
            $table->integer('sort_order')->nullable();
            $table->string('question');
            $table->string('slug')->nullable();
            $table->string('type');
            $table->string('scale', 50)->nullable();
            $table->string('design', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
