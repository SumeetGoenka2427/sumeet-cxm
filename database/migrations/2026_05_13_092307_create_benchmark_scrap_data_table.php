<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('benchmark_scrap_data', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('benchmark_id');
            $table->string('company_name')->nullable();
            $table->string('source')->nullable();
            $table->string('search_query')->nullable();

            $table->longText('review_text')->nullable();
            $table->decimal('rating', 3, 1)->nullable();
            $table->date('review_date')->nullable();

            $table->text('url')->nullable();
            $table->timestamp('scraped_at')->nullable();

            $table->timestamps();

            $table->foreign('benchmark_id')
                ->references('id')
                ->on('benchmarks')
                ->onDelete('cascade');

            $table->index('benchmark_id');
            $table->index('company_name');
            $table->index('source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benchmark_scrap_data');
    }
};
