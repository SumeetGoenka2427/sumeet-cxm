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
        Schema::create('surveys', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name')->comment('survey name ');
            $table->string('code', 2)->nullable();
            $table->integer('detailed_page')->nullable();
            $table->string('template', 45)->nullable()->default('default');
            $table->integer('client_id')->nullable()->index('workspace_id')->comment('client table primary key id');
            $table->string('font', 50)->nullable();
            $table->json('info_fields')->nullable();
            $table->tinyInteger('is_multilingual')->nullable();
            $table->string('text_color', 50)->nullable();
            $table->string('button_color', 50)->nullable();
            $table->string('survey_link')->nullable();
            $table->string('survey_link_qrcode')->nullable();
            $table->enum('status', ['1', '2', '3', '4'])->default('2')->comment('1=>active,2=>inactive,3=>paused,4=>completed');
            $table->enum('is_published', ['0', '1'])->default('0')->comment('0=> not published , 1=> published');
            $table->string('type', 45)->nullable();
            $table->date('end_date')->nullable()->comment('Survey end date');
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
