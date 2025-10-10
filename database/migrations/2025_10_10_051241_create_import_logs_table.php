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
        Schema::create('import_logs', function (Blueprint $table) {
            $table->bigIncrements('id')->index();
            $table->text('file')->nullable();
            $table->string('tp', 191)->nullable();
            $table->string('last_id_before', 191)->default('0');
            $table->string('last_id_after', 191)->default('0');
            $table->string('no_of_records', 191)->default('0');
            $table->string('no_of_records_imported', 191)->default('0');
            $table->text('verdict')->nullable();
            $table->string('status')->default('0')->comment('0=pending,1=triggered,2=failed
');
            $table->timestamps();

            $table->primary(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_logs');
    }
};
