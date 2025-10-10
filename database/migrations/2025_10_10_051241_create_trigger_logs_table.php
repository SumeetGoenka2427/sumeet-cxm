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
        Schema::create('trigger_logs', function (Blueprint $table) {
            $table->bigIncrements('id')->index('import_logs_id_index');
            $table->string('slug', 50)->nullable();
            $table->text('task')->nullable();
            $table->string('no_of_records', 191)->default('0');
            $table->string('no_of_records_imported', 191)->default('0');
            $table->text('verdict')->nullable();
            $table->integer('status')->default(0);
            $table->timestamps();

            $table->primary(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trigger_logs');
    }
};
