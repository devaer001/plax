<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('card_number', 19)->unique();
            $table->string('card_holder_name');
            $table->enum('card_type', ['debit', 'credit', 'prepaid']);
            $table->enum('card_brand', ['visa', 'mastercard', 'amex', 'discover']);
            $table->string('cvv', 4);
            $table->string('pin', 4)->nullable();
            $table->date('expiry_date');
            $table->date('issued_date');
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->decimal('available_credit', 15, 2)->nullable();
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->decimal('cashback_rate', 5, 2)->nullable();
            $table->json('rewards')->nullable();
            $table->enum('status', ['active', 'blocked', 'expired', 'cancelled'])->default('active');
            $table->boolean('is_virtual')->default(false);
            $table->boolean('is_contactless')->default(true);
            $table->boolean('is_international')->default(true);
            $table->json('limits')->nullable(); // per transaction limits
            $table->timestamps();
            
            $table->index('card_number');
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cards');
    }
};