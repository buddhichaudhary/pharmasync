<?php

namespace Tests\Feature;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Week 1 tests: authentication, users, roles and pharmacies. Run with: php artisan test */
class PharmaSyncTest extends TestCase
{
    use RefreshDatabase;

    private function pharmacy(string $name = 'Branch A'): Pharmacy
    {
        return Pharmacy::create(['name' => $name]);
    }

    private function makeUser(string $username = 'sita', string $role = 'cashier', ?Pharmacy $pharmacy = null, string $status = 'active'): User
    {
        $pharmacyId = $role === 'admin' ? null : ($pharmacy ?? $this->pharmacy())->pharmacy_id;

        return User::create([
            'username' => $username, 'password_hash' => 'secret123', 'full_name' => 'Test User',
            'role' => $role, 'pharmacy_id' => $pharmacyId, 'status' => $status,
        ]);
    }

    private function admin(string $username = 'admin1'): User
    {
        return $this->makeUser($username, 'admin');
    }

    private function userForm(array $override = []): array
    {
        $pharmacy = Pharmacy::first() ?? $this->pharmacy();

        return array_merge([
            'username' => 'ram', 'full_name' => 'Ram Shah', 'role' => 'cashier',
            'pharmacy_id' => $pharmacy->pharmacy_id, 'password' => 'secret123',
        ], $override);
    }

    // ---- FR-01: login and passwords ---------------------------------------------------------------

    public function test_password_is_stored_as_hash_not_plain_text(): void
    {
        $user = $this->makeUser();

        $this->assertNotSame('secret123', $user->password_hash);
        $this->assertTrue(Hash::check('secret123', $user->password_hash));
        $this->assertFalse(Hash::check('wrong-password', $user->password_hash));
    }

    public function test_user_can_log_in_and_reach_the_dashboard(): void
    {
        $this->makeUser('sita');

        $this->post('/login', ['username' => 'sita', 'password' => 'secret123'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Welcome back');
    }

    public function test_wrong_password_and_unknown_username_show_the_same_message(): void
    {
        $this->makeUser('sita');
        $message = 'Invalid username or password, or the account is inactive.';

        $this->post('/login', ['username' => 'sita', 'password' => 'nope'])->assertSessionHasErrors(['username' => $message]);
        $this->post('/login', ['username' => 'ghost', 'password' => 'nope'])->assertSessionHasErrors(['username' => $message]);
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $this->makeUser('sita', 'cashier', null, 'inactive');

        $this->post('/login', ['username' => 'sita', 'password' => 'secret123'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_sql_injection_in_username_is_harmless(): void
    {
        $this->makeUser('sita');

        $this->post('/login', ['username' => "x' OR '1'='1", 'password' => 'anything'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => 'sita', 'password' => 'bad']);
        }

        $this->post('/login', ['username' => 'sita', 'password' => 'bad'])->assertStatus(429);
    }

    public function test_logout_works_only_with_post(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/logout')->assertStatus(405);
        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_responses_carry_security_headers(): void
    {
        $this->get('/login')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    // ---- FR-03: roles and pharmacy access ---------------------------------------------------------

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_cashier_gets_403_on_admin_pages(): void
    {
        $cashier = $this->makeUser('sita', 'cashier');

        $this->actingAs($cashier)->get('/users')->assertForbidden();
        $this->actingAs($cashier)->get('/pharmacies')->assertForbidden();
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $this->actingAs($this->admin())->get('/users')->assertOk();
        $this->actingAs($this->admin('admin2'))->get('/pharmacies')->assertOk();
    }

    public function test_admin_can_access_any_pharmacy_others_only_their_own(): void
    {
        $a = $this->pharmacy('A');
        $b = $this->pharmacy('B');
        $admin = $this->admin();
        $pharmacist = $this->makeUser('ph', 'pharmacist', $a);

        $this->assertTrue($admin->canAccessPharmacy($a->pharmacy_id));
        $this->assertTrue($admin->canAccessPharmacy($b->pharmacy_id));
        $this->assertTrue($pharmacist->canAccessPharmacy($a->pharmacy_id));
        $this->assertFalse($pharmacist->canAccessPharmacy($b->pharmacy_id));
    }

    // ---- FR-02: user management -------------------------------------------------------------------

    public function test_admin_creates_a_user_who_is_active_by_default(): void
    {
        $this->actingAs($this->admin())->post('/users', $this->userForm())->assertRedirect('/users');

        $user = User::where('username', 'ram')->first();
        $this->assertNotNull($user);
        $this->assertSame('active', $user->status);
        $this->assertTrue(Hash::check('secret123', $user->password_hash));
    }

    public function test_duplicate_username_is_rejected(): void
    {
        $this->makeUser('ram');

        $this->actingAs($this->admin())->post('/users', $this->userForm(['username' => 'ram']))
            ->assertSessionHasErrors('username');
    }

    public function test_editing_a_user_may_keep_their_own_username(): void
    {
        $user = $this->makeUser('ram');

        $this->actingAs($this->admin())
            ->put('/users/' . $user->user_id, $this->userForm(['username' => 'ram', 'password' => '']))
            ->assertSessionHasNoErrors()->assertRedirect('/users');
    }

    public function test_short_password_and_invalid_role_are_rejected(): void
    {
        $this->actingAs($this->admin())->post('/users', $this->userForm(['password' => 'short', 'role' => 'boss']))
            ->assertSessionHasErrors(['password', 'role']);
    }

    public function test_pharmacist_and_cashier_need_a_pharmacy_but_admin_does_not(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/users', $this->userForm(['pharmacy_id' => '']))->assertSessionHasErrors('pharmacy_id');

        $this->actingAs($admin)->post('/users', $this->userForm(['username' => 'boss', 'role' => 'admin', 'pharmacy_id' => '']))
            ->assertSessionHasNoErrors();
        $this->assertNull(User::where('username', 'boss')->first()->pharmacy_id);
    }

    public function test_password_can_be_changed_and_empty_password_keeps_the_old_one(): void
    {
        $user = $this->makeUser('ram');
        $admin = $this->admin();

        $this->actingAs($admin)->put('/users/' . $user->user_id, $this->userForm(['password' => '']));
        $this->assertTrue(Hash::check('secret123', $user->fresh()->password_hash));

        $this->actingAs($admin)->put('/users/' . $user->user_id, $this->userForm(['password' => 'newpass456']));
        $this->assertTrue(Hash::check('newpass456', $user->fresh()->password_hash));
    }

    public function test_users_are_deactivated_not_deleted(): void
    {
        $user = $this->makeUser('ram');

        $this->actingAs($this->admin())->post('/users/' . $user->user_id . '/toggle')->assertSessionHas('success');

        $this->assertSame('inactive', $user->fresh()->status);
        $this->assertSame(1, User::where('username', 'ram')->count());
    }

    public function test_admin_cannot_deactivate_themselves_so_one_active_admin_always_remains(): void
    {
        $admin = $this->admin();
        $other = $this->admin('admin2');

        $this->actingAs($admin)->post('/users/' . $admin->user_id . '/toggle')->assertSessionHas('error');
        $this->assertSame('active', $admin->fresh()->status);

        $this->actingAs($admin)->post('/users/' . $other->user_id . '/toggle')->assertSessionHas('success');
        $this->assertSame(1, User::where('role', 'admin')->where('status', 'active')->count());
    }

    public function test_deactivated_user_is_logged_out_on_the_next_request(): void
    {
        $user = $this->makeUser('ram');
        $this->post('/login', ['username' => 'ram', 'password' => 'secret123']);
        $this->get('/dashboard')->assertOk();

        $user->update(['status' => 'inactive']);

        $this->app['auth']->forgetGuards();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    // ---- FR-04: pharmacies ------------------------------------------------------------------------

    public function test_pharmacy_can_be_added_and_excluded_from_redistribution(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/pharmacies', ['name' => 'City Pharmacy', 'is_active' => '1'])->assertRedirect('/pharmacies');

        $pharmacy = Pharmacy::where('name', 'City Pharmacy')->first();
        $this->assertTrue($pharmacy->is_active);
        $this->assertFalse($pharmacy->in_redistribution);   // checkbox was not ticked
    }

    public function test_pharmacy_name_is_required(): void
    {
        $this->actingAs($this->admin())->post('/pharmacies', ['name' => ''])->assertSessionHasErrors('name');
    }

    public function test_inactive_pharmacies_are_not_offered_when_adding_users(): void
    {
        $open = $this->pharmacy('Open Branch');
        Pharmacy::create(['name' => 'Closed Branch', 'is_active' => false]);

        $this->actingAs($this->admin())->get('/users/create')
            ->assertSee($open->name)->assertDontSee('Closed Branch');
    }
}
