<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 20)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('customer_code', 50);
            $table->string('customer_name');
            $table->text('customer_address');
            $table->date('invoice_date');
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();

            $table->index('invoice_date');
            $table->index('customer_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
