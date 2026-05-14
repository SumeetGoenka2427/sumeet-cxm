<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('benchmark_scrap_data', function (Blueprint $table) {
            $table->string('customer_segments')->nullable()->after('rating');
            $table->string('sentiment')->nullable()->after('customer_segments');
        });
    }

    public function down(): void
    {
        Schema::table('benchmark_scrap_data', function (Blueprint $table) {
            $table->dropColumn(['customer_segments', 'sentiment']);
        });
    }
};
