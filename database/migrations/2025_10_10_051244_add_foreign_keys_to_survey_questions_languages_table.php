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
        Schema::table('survey_questions_languages', function (Blueprint $table) {
            $table->foreign(['option_id'])->references(['id'])->on('options')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['question_id'])->references(['id'])->on('questions')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_questions_languages', function (Blueprint $table) {
            $table->dropForeign('survey_questions_languages_option_id_foreign');
            $table->dropForeign('survey_questions_languages_question_id_foreign');
        });
    }
};
