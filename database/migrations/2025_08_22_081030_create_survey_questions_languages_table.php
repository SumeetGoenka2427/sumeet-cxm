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
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->string('language_code', 10);
            $table->text('translated_text')->nullable();
            $table->foreignId('option_id')->nullable()->constrained('options')->onDelete('cascade');
            $table->text('translated_option')->nullable();
            $table->timestamps();

            $table->index(['question_id', 'language_code']);
            $table->index(['option_id', 'language_code']);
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
