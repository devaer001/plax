<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_reference', 50)->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('card_id')->nullable()->constrained();
            $table->foreignId('beneficiary_id')->nullable()->constrained();
            $table->enum('transaction_type', [
                'deposit', 'withdrawal', 'transfer', 'payment', 
                'purchase', 'refund', 'fee', 'interest', 'loan'
            ]);
            $table->enum('direction', ['inbound', 'outbound'])->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed', 'cancelled'])
                  ->default('pending');
            $table->decimal('amount', 15, 2);
            $table->decimal('fee', 15, 2)->default(0);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('description');
            $table->string('category')->nullable();
            $table->string('merchant_name')->nullable();
            $table->string('merchant_category')->nullable();
            $table->string('location')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('device_id')->nullable();
            $table->json('metadata')->nullable(); // additional data
            $table->timestamp('posted_at');
            $table->timestamps();
            
            $table->index('transaction_reference');
            $table->index('user_id');
            $table->index('account_id');
            $table->index('status');
            $table->index('posted_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};