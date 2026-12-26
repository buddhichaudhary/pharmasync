<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Medicine catalogue (shared by all branches): categories, medicines, suppliers. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id('category_id');
            $t->string('name', 100)->unique();
        });

        Schema::create('medicines', function (Blueprint $t) {
            $t->id('medicine_id');
            $t->foreignId('category_id')->constrained('categories', 'category_id');
            $t->string('name', 150);
            $t->string('generic_name', 150)->nullable();
            $t->string('dosage_form', 50);
            $t->string('strength', 50);
            $t->string('unit', 30);
            $t->decimal('selling_price', 10, 2);
            $t->boolean('is_active')->default(true);
            // The same medicine is not entered twice.
            $t->unique(['name', 'strength', 'dosage_form']);
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->id('supplier_id');
            $t->string('name', 150)->unique();
            $t->string('contact', 100);
            $t->string('address', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('categories');
    }
};
