<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Sales tables. The tables exist now; the screens are built in a later week. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $t) {
            $t->id('sale_id');
            $t->foreignId('pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->foreignId('user_id')->constrained('users', 'user_id');
            $t->string('invoice_no', 30)->unique();
            $t->dateTime('sale_date');
            $t->decimal('total', 12, 2);
        });

        Schema::create('sale_items', function (Blueprint $t) {
            $t->id('sale_item_id');
            $t->foreignId('sale_id')->constrained('sales', 'sale_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
            $t->foreignId('batch_id')->constrained('stock_batches', 'batch_id');
            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
