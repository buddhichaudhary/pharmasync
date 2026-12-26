<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Seasonal rules, redistribution recommendations and settings. Screens are built in later weeks. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $t) {
            $t->id('season_id');
            $t->string('name', 50);
            $t->unsignedTinyInteger('start_month');   // 1-12
            $t->unsignedTinyInteger('end_month');     // 1-12
        });

        Schema::create('diseases', function (Blueprint $t) {
            $t->id('disease_id');
            $t->string('name', 100)->unique();
        });

        Schema::create('season_rules', function (Blueprint $t) {
            $t->id('rule_id');
            $t->foreignId('season_id')->constrained('seasons', 'season_id');
            $t->foreignId('disease_id')->constrained('diseases', 'disease_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
        });

        Schema::create('redistribution_recommendations', function (Blueprint $t) {
            $t->id('recommendation_id');
            $t->foreignId('medicine_id')->constrained('medicines', 'medicine_id');
            $t->foreignId('from_pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->foreignId('to_pharmacy_id')->constrained('pharmacies', 'pharmacy_id');
            $t->foreignId('decided_by')->nullable()->constrained('users', 'user_id');
            $t->unsignedInteger('suggested_qty');
            $t->string('reason', 255);
            $t->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $t->dateTime('decided_at')->nullable();
            $t->string('reject_reason', 255)->nullable();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('setting_key', 50)->primary();
            $t->string('value', 255);
            $t->foreignId('updated_by')->nullable()->constrained('users', 'user_id');
            $t->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('redistribution_recommendations');
        Schema::dropIfExists('season_rules');
        Schema::dropIfExists('diseases');
        Schema::dropIfExists('seasons');
    }
};
