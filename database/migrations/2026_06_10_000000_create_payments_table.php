<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number', 64)->unique();
            $table->unsignedBigInteger('amount');
            $table->string('currency', 3)->default('IDR');
            $table->string('status', 32)->default('PENDING');
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('description')->nullable();
            $table->string('doku_request_id', 128)->nullable();
            $table->string('doku_session_id')->nullable();
            $table->string('doku_token_id')->nullable();
            $table->text('doku_payment_url')->nullable();
            $table->json('doku_response')->nullable();
            $table->json('doku_notification')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
