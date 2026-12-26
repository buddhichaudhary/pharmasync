<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Inventory and purchases: purchases, purchase_items, stock_batches, stock_levels. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $t) {
            $t->id('purchase_id');
            $t->foreignId('supplier_id')->constrained('suppliers', 'supplier_id');
            $t->foreignId('pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->date('purchase_date');
        });

        Schema::create('purchase_items', function (Blueprint $t) {
            $t->id('purchase_item_id');
            $t->foreignId('purchase_id')->constrained('purchases', 'purchase_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
            $t->string('batch_no', 50);
            $t->unsignedInteger('quantity');
            $t->decimal('cost_price', 10, 2);
            $t->date('expiry_date');
        });

        Schema::create('stock_batches', function (Blueprint $t) {
            $t->id('batch_id');
            $t->foreignId('pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
            $t->string('batch_no', 50);
            $t->unsignedInteger('quantity');
            $t->date('expiry_date');
            $t->unique(['pharmacy_id', 'medicine_id', 'batch_no', 'expiry_date'], 'stock_batches_unique');
        });

        Schema::create('stock_levels', function (Blueprint $t) {
            $t->foreignId('pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
            $t->unsignedInteger('min_level');
            $t->unsignedInteger('max_level');
            $t->primary(['pharmacy_id', 'medicine_id']);   // one row per branch + medicine
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_levels');
        Schema::dropIfExists('stock_batches');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
    }
};
