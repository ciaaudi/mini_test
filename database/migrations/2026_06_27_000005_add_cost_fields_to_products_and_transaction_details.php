<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('cost_price', 15, 2)->default(0)->after('price');
        });

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->decimal('cost_price', 15, 2)->default(0)->after('price');
            $table->decimal('cost_amount', 15, 2)->default(0)->after('amount');
            $table->decimal('gross_profit', 15, 2)->default(0)->after('cost_amount');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropColumn(['cost_price', 'cost_amount', 'gross_profit']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
};
