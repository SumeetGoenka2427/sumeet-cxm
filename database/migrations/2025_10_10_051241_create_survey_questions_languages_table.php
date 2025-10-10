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
        Schema::create('survey_questions_languages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_id')->nullable();
            $table->unsignedBigInteger('question_id');
            $table->string('language_code', 10);
            $table->text('translated_text')->nullable();
            $table->unsignedBigInteger('option_id')->nullable();
            $table->text('translated_option')->nullable();
            $table->timestamps();

            $table->index(['option_id', 'language_code']);
            $table->index(['question_id', 'language_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_questions_languages');
    }
};
