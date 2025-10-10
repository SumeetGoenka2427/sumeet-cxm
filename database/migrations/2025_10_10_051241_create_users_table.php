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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email', 64)->nullable();
            $table->string('phone', 64)->nullable();
            $table->string('role', 64)->nullable();
            $table->enum('status', ['0', '1', '2'])->nullable()->default('1');
            $table->enum('type', ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11'])->default('0')->comment('0=> client , 1 => User client , 2 => superadmin,3=>country HO,4=> regional SPOC,5=>NPA LEADS , 6=>TP6 caller,7=>TP7 caller , 8=>TP8 caller , 9=>TP9 caller , 10 => TP10caller , 11 => TP3caller');
            $table->string('password');
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
