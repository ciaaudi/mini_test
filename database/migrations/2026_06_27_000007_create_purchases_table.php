<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_number', 20)->unique();
            $table->date('purchase_date');
            $table->string('supplier_name');
            $table->text('notes')->nullable();
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();

            $table->index('purchase_date');
            $table->index('supplier_name');
        });

        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $table->string('purchase_number', 20);
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('product_code', 50);
            $table->string('product_name');
            $table->unsignedInteger('qty');
            $table->decimal('cost_price', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->timestamps();

            $table->index('purchase_number');
            $table->index('product_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
        Schema::dropIfExists('purchases');
    }
};
