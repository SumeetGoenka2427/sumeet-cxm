<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('benchmark_company_urls', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('benchmark_company_id');
            $table->text('url');

            $table->timestamps();

            $table->foreign('benchmark_company_id')
                ->references('id')
                ->on('benchmark_companies')
                ->onDelete('cascade');

            $table->index('benchmark_company_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benchmark_company_urls');
    }
};
