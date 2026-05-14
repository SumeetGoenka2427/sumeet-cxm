<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('benchmark_parameters', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('benchmark_id');
            $table->string('parameter_name');

            $table->timestamps();

            $table->foreign('benchmark_id')
                ->references('id')
                ->on('benchmarks')
                ->onDelete('cascade');

            $table->index('benchmark_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benchmark_parameters');
    }
};
