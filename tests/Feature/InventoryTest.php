<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\StockBatch;
use App\Models\StockLevel;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Week 3 tests: RBAC, medicines, suppliers, purchases, stock levels and low-stock alerts. */
class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, ?Pharmacy $pharmacy = null, ?string $name = null): User
    {
        $pharmacy ??= Pharmacy::first() ?? Pharmacy::create(['name' => 'Branch A']);

        return User::create([
            'username' => $name ?? $role.rand(100, 999), 'password_hash' => 'secret123', 'full_name' => 'T '.$role,
            'role' => $role, 'pharmacy_id' => $role === 'admin' ? null : $pharmacy->pharmacy_id, 'status' => 'active',
        ]);
    }

    private function medicine(string $name = 'Paracetamol'): Medicine
    {
        $cat = Category::firstOrCreate(['name' => 'Analgesic']);

        return Medicine::create([
            'category_id' => $cat->category_id, 'name' => $name, 'dosage_form' => 'Tablet',
            'strength' => '500 mg', 'unit' => 'strip', 'selling_price' => 10, 'is_active' => true,
        ]);
    }

    private function supplier(): Supplier
    {
        return Supplier::create(['name' => 'ABC Traders', 'contact' => '9800000000']);
    }

    private function medicineForm(array $o = []): array
    {
        return array_merge([
            'category_id' => Category::firstOrCreate(['name' => 'Analgesic'])->category_id, 'name' => 'Cetamol',
            'dosage_form' => 'Tablet', 'strength' => '500 mg', 'unit' => 'strip', 'selling_price' => '12.50',
        ], $o);
    }

    private function purchaseForm(Medicine $m, Supplier $s, array $item = []): array
    {
        return [
            'supplier_id' => $s->supplier_id, 'purchase_date' => now()->toDateString(),
            'items' => [array_merge([
                'medicine_id' => $m->medicine_id, 'batch_no' => 'B1', 'quantity' => 50,
                'cost_price' => 5, 'expiry_date' => now()->addYear()->toDateString(),
            ], $item)],
        ];
    }

    // ---- RBAC -------------------------------------------------------------------------------------

    public function test_cashier_cannot_open_medicines_suppliers_stock_or_purchases(): void
    {
        $this->actingAs($this->user('cashier'));
        foreach (['medicines.index', 'suppliers.index', 'stock.index', 'purchases.index', 'users.index', 'roles.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
    }

    public function test_pharmacist_can_open_inventory_pages_but_not_admin_pages(): void
    {
        $this->actingAs($this->user('pharmacist'));
        foreach (['medicines.index', 'suppliers.index', 'stock.index', 'purchases.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('users.index'))->assertForbidden();
        $this->get(route('pharmacies.index'))->assertForbidden();
    }

    public function test_admin_sees_roles_matrix(): void
    {
        $this->actingAs($this->user('admin'));
        $this->get(route('roles.index'))->assertOk()->assertSee('Record purchases');
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get(route('medicines.index'))->assertRedirect(route('login'));
    }

    public function test_permission_helper_follows_config(): void
    {
        $this->assertTrue($this->user('pharmacist')->hasPermission('medicines.manage'));
        $this->assertFalse($this->user('cashier')->hasPermission('medicines.manage'));
        $this->assertTrue($this->user('cashier')->hasPermission('sales.create'));
        $this->assertFalse($this->user('pharmacist')->hasPermission('users.manage'));
    }

    // ---- Medicines --------------------------------------------------------------------------------

    public function test_pharmacist_can_add_a_medicine(): void
    {
        $this->actingAs($this->user('pharmacist'));
        $this->post(route('medicines.store'), $this->medicineForm())->assertRedirect(route('medicines.index'));
        $this->assertDatabaseHas('medicines', ['name' => 'Cetamol', 'is_active' => 1]);
    }

    public function test_same_medicine_name_strength_and_form_is_rejected(): void
    {
        $this->actingAs($this->user('admin'));
        $this->medicine('Cetamol');
        $this->post(route('medicines.store'), $this->medicineForm())->assertSessionHasErrors('name');
        $this->assertSame(1, Medicine::count());
    }

    public function test_same_name_with_other_strength_is_allowed(): void
    {
        $this->actingAs($this->user('admin'));
        $this->medicine('Cetamol');
        $this->post(route('medicines.store'), $this->medicineForm(['strength' => '650 mg']))->assertSessionDoesntHaveErrors();
        $this->assertSame(2, Medicine::count());
    }

    public function test_negative_price_is_rejected(): void
    {
        $this->actingAs($this->user('admin'));
        $this->post(route('medicines.store'), $this->medicineForm(['selling_price' => '-1']))->assertSessionHasErrors('selling_price');
    }

    public function test_medicine_can_be_edited_and_keep_its_own_name(): void
    {
        $this->actingAs($this->user('admin'));
        $m = $this->medicine();
        $this->put(route('medicines.update', $m), $this->medicineForm(['name' => 'Paracetamol', 'selling_price' => '15']))
            ->assertRedirect(route('medicines.index'));
        $this->assertSame('15.00', $m->fresh()->selling_price);
    }

    public function test_medicine_is_deactivated_not_deleted(): void
    {
        $this->actingAs($this->user('admin'));
        $m = $this->medicine();
        $this->post(route('medicines.toggle', $m))->assertRedirect();
        $this->assertFalse($m->fresh()->is_active);
        $this->assertSame(1, Medicine::count());
    }

    public function test_medicine_search_finds_by_name_and_generic_name(): void
    {
        $this->actingAs($this->user('admin'));
        $this->medicine('Napa');
        $m = $this->medicine('Crocin');
        $m->update(['generic_name' => 'Acetaminophen']);

        $this->get(route('medicines.index', ['q' => 'napa']))->assertSee('Napa')->assertDontSee('Crocin');
        $this->get(route('medicines.index', ['q' => 'aceta']))->assertSee('Crocin')->assertDontSee('Napa');
    }

    public function test_search_with_sql_characters_is_safe(): void
    {
        $this->actingAs($this->user('admin'));
        $this->medicine('Napa');
        $this->get(route('medicines.index', ['q' => "' OR 1=1 --"]))->assertOk()->assertDontSee('Napa');
    }

    public function test_script_in_medicine_name_is_escaped(): void
    {
        $this->actingAs($this->user('admin'));
        $this->medicine('<script>alert(1)</script>');
        $this->get(route('medicines.index'))->assertDontSee('<script>alert(1)</script>', false);
    }

    // ---- Suppliers --------------------------------------------------------------------------------

    public function test_supplier_add_edit_search_and_unique_name(): void
    {
        $this->actingAs($this->user('pharmacist'));
        $this->post(route('suppliers.store'), ['name' => 'Sky Pharma', 'contact' => '01-555'])->assertRedirect(route('suppliers.index'));
        $s = Supplier::where('name', 'Sky Pharma')->firstOrFail();

        $this->put(route('suppliers.update', $s), ['name' => 'Sky Pharma Ltd', 'contact' => '01-555'])->assertRedirect(route('suppliers.index'));
        $this->assertSame('Sky Pharma Ltd', $s->fresh()->name);

        $this->get(route('suppliers.index', ['q' => 'sky']))->assertSee('Sky Pharma Ltd');
        $this->post(route('suppliers.store'), ['name' => 'Sky Pharma Ltd', 'contact' => 'x'])->assertSessionHasErrors('name');
    }

    // ---- Purchases and stock ----------------------------------------------------------------------

    public function test_purchase_adds_stock_batch(): void
    {
        $user = $this->user('pharmacist');
        $this->actingAs($user);
        $m = $this->medicine();

        $this->post(route('purchases.store'), $this->purchaseForm($m, $this->supplier()))->assertRedirect();

        $this->assertDatabaseCount('purchases', 1);
        $this->assertDatabaseCount('purchase_items', 1);
        $this->assertDatabaseHas('stock_batches', ['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $m->medicine_id, 'batch_no' => 'B1', 'quantity' => 50]);
    }

    public function test_same_batch_received_again_increases_quantity(): void
    {
        $this->actingAs($this->user('pharmacist'));
        $m = $this->medicine();
        $s = $this->supplier();

        $this->post(route('purchases.store'), $this->purchaseForm($m, $s));
        $this->post(route('purchases.store'), $this->purchaseForm($m, $s, ['quantity' => 25]));

        $this->assertSame(1, StockBatch::count());
        $this->assertSame(75, (int) StockBatch::first()->quantity);
        $this->assertSame(2, \App\Models\Purchase::count());
    }

    public function test_purchase_with_past_expiry_or_zero_quantity_is_rejected(): void
    {
        $this->actingAs($this->user('pharmacist'));
        $m = $this->medicine();
        $s = $this->supplier();

        $this->post(route('purchases.store'), $this->purchaseForm($m, $s, ['expiry_date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('items.0.expiry_date');
        $this->post(route('purchases.store'), $this->purchaseForm($m, $s, ['quantity' => 0]))
            ->assertSessionHasErrors('items.0.quantity');
        $this->assertDatabaseCount('purchases', 0);
        $this->assertDatabaseCount('stock_batches', 0);
    }

    public function test_pharmacist_branch_comes_from_account_not_from_form(): void
    {
        $a = Pharmacy::create(['name' => 'Branch A']);
        $b = Pharmacy::create(['name' => 'Branch B']);
        $this->actingAs($this->user('pharmacist', $a));
        $m = $this->medicine();

        $form = $this->purchaseForm($m, $this->supplier()) + ['pharmacy_id' => $b->pharmacy_id];
        $this->post(route('purchases.store'), $form);

        $this->assertDatabaseHas('stock_batches', ['pharmacy_id' => $a->pharmacy_id]);
        $this->assertDatabaseMissing('stock_batches', ['pharmacy_id' => $b->pharmacy_id]);
    }

    public function test_pharmacist_cannot_open_purchase_of_another_branch(): void
    {
        $a = Pharmacy::create(['name' => 'Branch A']);
        $b = Pharmacy::create(['name' => 'Branch B']);
        $purchase = \App\Models\Purchase::create(['supplier_id' => $this->supplier()->supplier_id, 'pharmacy_id' => $b->pharmacy_id, 'purchase_date' => now()->toDateString()]);

        $this->actingAs($this->user('pharmacist', $a));
        $this->get(route('purchases.show', $purchase))->assertForbidden();
    }

    public function test_admin_can_record_purchase_for_chosen_branch(): void
    {
        $a = Pharmacy::create(['name' => 'Branch A']);
        $b = Pharmacy::create(['name' => 'Branch B']);
        $this->actingAs($this->user('admin'));
        $m = $this->medicine();

        $this->post(route('purchases.store'), $this->purchaseForm($m, $this->supplier()) + ['pharmacy_id' => $b->pharmacy_id]);
        $this->assertDatabaseHas('stock_batches', ['pharmacy_id' => $b->pharmacy_id]);
    }

    public function test_expired_batches_are_not_counted_in_stock(): void
    {
        $user = $this->user('pharmacist');
        $m = $this->medicine();
        StockBatch::create(['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $m->medicine_id, 'batch_no' => 'OLD', 'quantity' => 100, 'expiry_date' => now()->subDay()->toDateString()]);
        StockBatch::create(['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $m->medicine_id, 'batch_no' => 'NEW', 'quantity' => 30, 'expiry_date' => now()->addMonth()->toDateString()]);

        $row = app(StockService::class)->summary($user->pharmacy_id)->first();
        $this->assertSame(30, $row->current);
    }

    // ---- Levels and alerts ------------------------------------------------------------------------

    public function test_status_rules(): void
    {
        $this->assertSame('low', StockService::status(10, 10, 100));    // equal to min = low
        $this->assertSame('low', StockService::status(0, 10, 100));
        $this->assertSame('ok', StockService::status(11, 10, 100));
        $this->assertSame('ok', StockService::status(100, 10, 100));    // equal to max = ok
        $this->assertSame('over', StockService::status(101, 10, 100));
        $this->assertSame('none', StockService::status(0, null, null)); // no levels = no alert
    }

    public function test_levels_can_be_saved_and_updated(): void
    {
        $user = $this->user('pharmacist');
        $this->actingAs($user);
        $m = $this->medicine();

        $this->put(route('stock.update', $m), ['min_level' => 10, 'max_level' => 100])->assertRedirect();
        $this->put(route('stock.update', $m), ['min_level' => 20, 'max_level' => 200])->assertRedirect();

        $this->assertSame(1, StockLevel::count());
        $this->assertDatabaseHas('stock_levels', ['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $m->medicine_id, 'min_level' => 20, 'max_level' => 200]);
    }

    public function test_max_below_min_is_rejected(): void
    {
        $this->actingAs($this->user('pharmacist'));
        $m = $this->medicine();
        $this->put(route('stock.update', $m), ['min_level' => 50, 'max_level' => 10])->assertSessionHasErrors('max_level');
        $this->assertSame(0, StockLevel::count());
    }

    public function test_low_stock_alert_shows_on_inventory_and_dashboard(): void
    {
        $user = $this->user('pharmacist');
        $this->actingAs($user);
        $low = $this->medicine('Lowmed');
        $fine = $this->medicine('Finemed');
        StockLevel::set($user->pharmacy_id, $low->medicine_id, 10, 100);
        StockLevel::set($user->pharmacy_id, $fine->medicine_id, 10, 100);
        StockBatch::create(['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $low->medicine_id, 'batch_no' => 'X', 'quantity' => 5, 'expiry_date' => now()->addYear()->toDateString()]);
        StockBatch::create(['pharmacy_id' => $user->pharmacy_id, 'medicine_id' => $fine->medicine_id, 'batch_no' => 'Y', 'quantity' => 50, 'expiry_date' => now()->addYear()->toDateString()]);

        $this->get(route('stock.index'))->assertSee('Low stock');
        $this->get(route('stock.index', ['filter' => 'low']))->assertSee('Lowmed')->assertDontSee('Finemed');
        $this->get(route('dashboard'))->assertSee('low-stock');
    }

    public function test_pharmacist_only_sees_own_branch_stock(): void
    {
        $a = Pharmacy::create(['name' => 'Branch A']);
        $b = Pharmacy::create(['name' => 'Branch B']);
        $m = $this->medicine('Crossmed');
        StockBatch::create(['pharmacy_id' => $b->pharmacy_id, 'medicine_id' => $m->medicine_id, 'batch_no' => 'Z', 'quantity' => 500, 'expiry_date' => now()->addYear()->toDateString()]);

        $this->actingAs($this->user('pharmacist', $a));
        // Trying ?pharmacy_id=B is ignored: the pharmacist still sees Branch A (stock 0).
        $response = $this->get(route('stock.index', ['pharmacy_id' => $b->pharmacy_id]));
        $response->assertOk()->assertDontSee('<td class="text-end">500</td>', false);
    }

    public function test_no_delete_routes_exist(): void
    {
        $this->actingAs($this->user('admin'));
        $m = $this->medicine();
        $this->delete('/medicines/'.$m->medicine_id)->assertStatus(405);
        $this->delete('/suppliers/1')->assertStatus(405);
    }
}
