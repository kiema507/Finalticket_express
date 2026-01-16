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
        Schema::create('m_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('request_id')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('phone');
            $table->decimal('amount', 15, 2);
            $table->string('currency')->default('XOF');
            $table->string('status')->default('PENDING');
            $table->string('type')->default('USSD_PUSH'); // USSD_PUSH, OTP, TRANSFER
            $table->string('moov_status')->nullable();
            $table->text('message')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_transactions');
    }
};
