<?php

namespace Database\Seeders;

use App\Models\Pharmacy;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** One starting pharmacy. Rename it from the Pharmacies screen after you log in. */
    public function run(): void
    {
        if (Pharmacy::count() === 0) {
            Pharmacy::create(['name' => 'Main Pharmacy', 'address' => '', 'phone' => '']);
        }
    }
}
