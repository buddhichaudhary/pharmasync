<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Runs before the users table (file names sort alphabetically: "pharmacies" < "users"),
// because users.pharmacy_id is a foreign key to this table.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id('pharmacy_id');
            $table->string('name', 100);
            $table->string('address', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('in_redistribution')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};
