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
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->integer('id', true)->unique('id');
            $table->string('message_id', 50)->nullable();
            $table->text('response')->nullable();
            $table->integer('survey_id');
            $table->string('customer_id', 45)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->boolean('is_delivered')->default(false)->comment('0=> not send email , 1=> send email');
            $table->boolean('reminder_count')->default(false);
            $table->string('slug', 50)->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->primary(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
