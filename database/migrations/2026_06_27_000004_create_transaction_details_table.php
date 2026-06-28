<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_number', 20);
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('product_code', 50);
            $table->string('product_name');
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2);
            $table->decimal('disc_1', 5, 2)->default(0);
            $table->decimal('disc_2', 5, 2)->default(0);
            $table->decimal('disc_3', 5, 2)->default(0);
            $table->decimal('net_price', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->timestamps();

            $table->index('invoice_number');
            $table->index('product_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
