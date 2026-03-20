<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained();
            $table->string('account_number', 20)->unique();
            $table->string('account_name');
            $table->enum('account_type', ['checking', 'savings', 'money_market', 'cd', 'credit']);
            $table->enum('ownership_type', ['individual', 'joint', 'business'])->default('individual');
            $table->decimal('balance', 15, 2)->default(0);
            $table->decimal('available_balance', 15, 2)->default(0);
            $table->decimal('ledger_balance', 15, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->date('opened_date');
            $table->date('closed_date')->nullable();
            $table->enum('status', ['active', 'dormant', 'frozen', 'closed'])->default('active');
            $table->boolean('is_lien')->default(false);
            $table->decimal('lien_amount', 15, 2)->nullable();
            $table->string('routing_number', 9);
            $table->string('swift_code', 20)->nullable();
            $table->string('iban', 34)->nullable();
            $table->json('features')->nullable(); // overdraft, checks, etc
            $table->json('limits')->nullable(); // daily limits, etc
            $table->timestamps();
            
            // Indexes
            $table->index('account_number');
            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounts');
    }
};