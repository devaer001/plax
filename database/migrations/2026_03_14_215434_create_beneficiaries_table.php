<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('account_number', 20);
            $table->string('bank_name');
            $table->string('bank_code', 20)->nullable();
            $table->string('routing_number', 9)->nullable();
            $table->string('swift_code', 20)->nullable();
            $table->string('iban', 34)->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('beneficiary_type', ['individual', 'business'])->default('individual');
            $table->enum('transfer_type', ['domestic', 'international'])->default('domestic');
            $table->integer('transfer_limit')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('beneficiaries');
    }
};