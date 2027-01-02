<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo data for the viva and screenshots: 3 pharmacies, 31 medicines, 5 suppliers,
 * 12 purchases with batches, and min/max levels (some low, some over, some near expiry).
 * Run:  php artisan db:seed --class=DemoDataSeeder
 * Safe to run again: it does nothing if purchases already exist.
 * Names are generic medicine names and fictional suppliers. Not real business data.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('purchases')->count() > 0) {
            $this->command?->warn('Purchases already exist. Demo data was not added again.');
            return;
        }

        mt_srand(2026); // same data every time
        $today = Carbon::today();

        DB::transaction(function () use ($today) {
            $pharmacies = [];
            foreach ([
                ['Main Pharmacy', 'Main Road, Biratnagar', '021-500001'],
                ['Itahari Branch', 'Dharan Road, Itahari', '025-500002'],
                ['Dharan Branch', 'Bhanu Chowk, Dharan', '025-500003'],
            ] as [$name, $address, $phone]) {
                $pharmacies[] = $this->idOf('pharmacies', 'pharmacy_id', ['name' => $name],
                    ['name' => $name, 'address' => $address, 'phone' => $phone, 'is_active' => 1, 'in_redistribution' => 1]);
            }

            $cat = [];
            foreach (['Antibiotic', 'Analgesic', 'Antipyretic', 'Antihistamine', 'Antacid', 'Vitamin', 'Cough & Cold', 'Other'] as $c) {
                $cat[$c] = $this->idOf('categories', 'category_id', ['name' => $c], ['name' => $c]);
            }

            $list = [
                ['Paracetamol', 'Paracetamol', 'Antipyretic', 'Tablet', '500 mg', 'strip of 10', 15.00],
                ['Paracetamol Syrup', 'Paracetamol', 'Antipyretic', 'Syrup', '120 mg/5 ml', 'bottle 60 ml', 55.00],
                ['Ibuprofen', 'Ibuprofen', 'Analgesic', 'Tablet', '400 mg', 'strip of 10', 25.00],
                ['Diclofenac', 'Diclofenac Sodium', 'Analgesic', 'Tablet', '50 mg', 'strip of 10', 30.00],
                ['Aspirin', 'Acetylsalicylic Acid', 'Analgesic', 'Tablet', '75 mg', 'strip of 14', 28.00],
                ['Amoxicillin', 'Amoxicillin', 'Antibiotic', 'Capsule', '500 mg', 'strip of 10', 80.00],
                ['Amoxicillin Syrup', 'Amoxicillin', 'Antibiotic', 'Syrup', '125 mg/5 ml', 'bottle 60 ml', 95.00],
                ['Azithromycin', 'Azithromycin', 'Antibiotic', 'Tablet', '500 mg', 'strip of 3', 120.00],
                ['Ciprofloxacin', 'Ciprofloxacin', 'Antibiotic', 'Tablet', '500 mg', 'strip of 10', 90.00],
                ['Metronidazole', 'Metronidazole', 'Antibiotic', 'Tablet', '400 mg', 'strip of 10', 35.00],
                ['Cefixime', 'Cefixime', 'Antibiotic', 'Tablet', '200 mg', 'strip of 10', 160.00],
                ['Doxycycline', 'Doxycycline', 'Antibiotic', 'Capsule', '100 mg', 'strip of 10', 70.00],
                ['Cetirizine', 'Cetirizine', 'Antihistamine', 'Tablet', '10 mg', 'strip of 10', 20.00],
                ['Loratadine', 'Loratadine', 'Antihistamine', 'Tablet', '10 mg', 'strip of 10', 40.00],
                ['Chlorpheniramine', 'Chlorpheniramine Maleate', 'Antihistamine', 'Tablet', '4 mg', 'strip of 10', 10.00],
                ['Fexofenadine', 'Fexofenadine', 'Antihistamine', 'Tablet', '120 mg', 'strip of 10', 85.00],
                ['Pantoprazole', 'Pantoprazole', 'Antacid', 'Tablet', '40 mg', 'strip of 10', 65.00],
                ['Omeprazole', 'Omeprazole', 'Antacid', 'Capsule', '20 mg', 'strip of 10', 45.00],
                ['Antacid Suspension', 'Aluminium + Magnesium Hydroxide', 'Antacid', 'Suspension', '200 ml', 'bottle 200 ml', 110.00],
                ['Vitamin C', 'Ascorbic Acid', 'Vitamin', 'Tablet', '500 mg', 'strip of 10', 30.00],
                ['Vitamin B Complex', 'Vitamin B Complex', 'Vitamin', 'Tablet', 'Standard', 'strip of 10', 35.00],
                ['Calcium + Vitamin D3', 'Calcium Carbonate + Cholecalciferol', 'Vitamin', 'Tablet', '500 mg + 250 IU', 'strip of 15', 120.00],
                ['Multivitamin', 'Multivitamin and Minerals', 'Vitamin', 'Capsule', 'Standard', 'strip of 10', 150.00],
                ['Zinc', 'Zinc Sulphate', 'Vitamin', 'Tablet', '20 mg', 'strip of 10', 40.00],
                ['Cough Syrup', 'Dextromethorphan', 'Cough & Cold', 'Syrup', '15 mg/5 ml', 'bottle 100 ml', 90.00],
                ['Ambroxol Syrup', 'Ambroxol', 'Cough & Cold', 'Syrup', '30 mg/5 ml', 'bottle 100 ml', 85.00],
                ['Salbutamol', 'Salbutamol', 'Cough & Cold', 'Tablet', '4 mg', 'strip of 10', 18.00],
                ['Decongestant', 'Phenylephrine + Paracetamol', 'Cough & Cold', 'Tablet', 'Standard', 'strip of 10', 32.00],
                ['ORS', 'Oral Rehydration Salts', 'Other', 'Powder', '20.5 g', 'sachet', 25.00],
                ['Povidone Iodine', 'Povidone Iodine', 'Other', 'Solution', '5%', 'bottle 100 ml', 75.00],
                ['Bandage Roll', 'Cotton Bandage', 'Other', 'Other', '10 cm', 'roll', 35.00],
            ];
            $meds = [];
            foreach ($list as [$name, $generic, $category, $form, $strength, $unit, $price]) {
                $id = $this->idOf('medicines', 'medicine_id',
                    ['name' => $name, 'strength' => $strength, 'dosage_form' => $form],
                    ['category_id' => $cat[$category], 'name' => $name, 'generic_name' => $generic, 'dosage_form' => $form,
                     'strength' => $strength, 'unit' => $unit, 'selling_price' => $price, 'is_active' => 1]);
                $meds[$id] = [$price, in_array($form, ['Syrup', 'Suspension', 'Solution'], true)];
            }
            $medIds = array_keys($meds);

            $suppliers = [];
            foreach ([
                ['Himal Pharma Distributors', '01-5550101', 'Teku, Kathmandu'],
                ['Koshi Medical Suppliers', '021-555102', 'Traffic Chowk, Biratnagar'],
                ['Everest Healthcare Traders', '051-555103', 'Adarsha Nagar, Birgunj'],
                ['Terai Pharma Wholesale', '025-555104', 'Main Road, Itahari'],
                ['Sagarmatha Drug House', '01-5550105', 'New Road, Kathmandu'],
            ] as [$name, $contact, $address]) {
                $suppliers[] = $this->idOf('suppliers', 'supplier_id', ['name' => $name],
                    ['name' => $name, 'contact' => $contact, 'address' => $address]);
            }

            $batchNo = 1;
            $current = [];
            foreach ($pharmacies as $p => $pharmacyId) {
                for ($n = 0; $n < 4; $n++) {
                    $date = $today->copy()->subDays(80 - $n * 25 - $p * 3)->toDateString();
                    $purchaseId = DB::table('purchases')->insertGetId([
                        'supplier_id' => $suppliers[($p + $n) % count($suppliers)],
                        'pharmacy_id' => $pharmacyId,
                        'purchase_date' => $date,
                    ]);

                    $picked = array_rand(array_flip($medIds), 8);
                    if ($p === 0) {
                        $picked = array_diff($picked, [$medIds[6]]);
                    }
                    $items = [];
                    foreach ($picked as $medId) {
                        [$price, $liquid] = $meds[$medId];
                        $qty = $liquid ? mt_rand(20, 120) : mt_rand(100, 600);
                        $items[] = [$medId, $qty, mt_rand(180, 720)];
                    }

                    if ($n === 0) {
                        $items[] = [$medIds[0], 150, 20];
                        if ($p === 0) {
                            $items[] = [$medIds[6], 60, -15];
                        }
                    }

                    foreach ($items as [$medId, $qty, $expiryDays]) {
                        $expiry = $today->copy()->addDays($expiryDays)->toDateString();
                        $batch = sprintf('B%s-%04d', $today->format('ym'), $batchNo++);
                        DB::table('purchase_items')->insert([
                            'purchase_id' => $purchaseId, 'medicine_id' => $medId, 'batch_no' => $batch,
                            'quantity' => $qty, 'cost_price' => round($meds[$medId][0] * (mt_rand(60, 80) / 100), 2),
                            'expiry_date' => $expiry,
                        ]);
                        DB::table('stock_batches')->insert([
                            'pharmacy_id' => $pharmacyId, 'medicine_id' => $medId, 'batch_no' => $batch,
                            'quantity' => $qty, 'expiry_date' => $expiry,
                        ]);
                        $current[$pharmacyId][$medId] = ($current[$pharmacyId][$medId] ?? 0) + ($expiryDays >= 0 ? $qty : 0);
                    }
                }
            }

            foreach ($current as $pharmacyId => $byMedicine) {
                $i = 0;
                foreach ($byMedicine as $medId => $qty) {
                    $i++;
                    if ($qty === 0) {
                        [$min, $max] = [20, 80];
                    } elseif ($i % 7 === 0) {
                        $min = $qty + mt_rand(5, 20);
                        $max = $min * 4;
                    } elseif ($i % 9 === 0) {
                        $max = max(2, intdiv($qty, 2));
                        $min = intdiv($max, 4);
                    } else {
                        $min = intdiv($qty, 4);
                        $max = $qty * 2;
                    }
                    DB::table('stock_levels')->updateOrInsert(
                        ['pharmacy_id' => $pharmacyId, 'medicine_id' => $medId],
                        ['min_level' => $min, 'max_level' => $max]
                    );
                }
            }
        });

        $this->command?->info('Demo data added: 3 pharmacies, 31 medicines, 5 suppliers, 12 purchases.');
    }

    private function idOf(string $table, string $idColumn, array $where, array $row): int
    {
        $id = DB::table($table)->where($where)->value($idColumn);

        return $id ? (int) $id : (int) DB::table($table)->insertGetId($row);
    }
}
