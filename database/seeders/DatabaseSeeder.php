<?php

namespace Database\Seeders;

use App\Models\Pharmacy;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** One starting pharmacy (rename it after login) and the medicine categories. Safe to run again. */
    public function run(): void
    {
        if (Pharmacy::count() === 0) {
            Pharmacy::create(['name' => 'Main Pharmacy', 'address' => '', 'phone' => '']);
        }

        $this->call(CategorySeeder::class);
    }
}
