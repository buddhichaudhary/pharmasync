<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Week 3 UI tests: short names, user photos, medicine autocomplete, live search pages. */
class UiTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $fullName = 'Buddhi Kumar Chaudhary'): User
    {
        $pharmacy = Pharmacy::first() ?? Pharmacy::create(['name' => 'Branch A']);

        return User::create([
            'username' => $role.rand(100, 999), 'password_hash' => 'secret123', 'full_name' => $fullName,
            'role' => $role, 'pharmacy_id' => $role === 'admin' ? null : $pharmacy->pharmacy_id, 'status' => 'active',
        ]);
    }

    private function medicine(string $name): Medicine
    {
        $cat = Category::firstOrCreate(['name' => 'Analgesic']);

        return Medicine::create([
            'category_id' => $cat->category_id, 'name' => $name, 'dosage_form' => 'Tablet',
            'strength' => '500 mg', 'unit' => 'strip', 'selling_price' => 10, 'is_active' => true,
        ]);
    }

    /** A real 1x1 PNG, so the test does not need the GD extension. */
    private function png(string $name): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    private function userForm(array $extra = []): array
    {
        return array_merge([
            'username' => 'newcashier', 'full_name' => 'Ram Sharma', 'role' => 'cashier',
            'pharmacy_id' => Pharmacy::first()->pharmacy_id, 'password' => 'secret123',
        ], $extra);
    }

    private function photoFile(User $user): string
    {
        return public_path('uploads/avatars/'.$user->photo);
    }

    public function test_initials_are_short_and_upper_case(): void
    {
        $this->assertSame('BKC', $this->user('admin')->initials());
        $this->assertSame('RS', $this->user('pharmacist', 'ram sharma')->initials());
        $this->assertSame('ABC', $this->user('cashier', 'a b c d')->initials());   // at most 3 letters
    }

    public function test_top_bar_shows_short_name_and_role(): void
    {
        $this->actingAs($this->user('admin'))->get('/dashboard')
            ->assertOk()->assertSee('BKC')->assertSee('Admin');
    }

    public function test_admin_can_add_a_user_with_a_photo(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->post(route('users.store'), $this->userForm(['photo' => $this->png('a.png')]))
            ->assertRedirect(route('users.index'));

        $new = User::where('username', 'newcashier')->first();
        $this->assertNotNull($new->photo);
        $this->assertFileExists($this->photoFile($new));

        $new->removePhoto();   // clean up the test file
    }

    public function test_admin_can_replace_and_remove_a_users_photo(): void
    {
        $admin = $this->user('admin');
        $staff = $this->user('cashier');
        $form = $this->userForm(['username' => $staff->username, 'password' => '']);

        $this->actingAs($admin)->put(route('users.update', $staff), $form + ['photo' => $this->png('one.png')])->assertRedirect();
        $first = $staff->fresh();
        $this->assertFileExists($this->photoFile($first));
        $firstPath = $this->photoFile($first);

        $this->actingAs($admin)->put(route('users.update', $staff), $form + ['photo' => $this->png('two.png')])->assertRedirect();
        $second = $staff->fresh();
        $this->assertNotSame($first->photo, $second->photo);
        $this->assertFileDoesNotExist($firstPath);           // the old file is deleted

        $secondPath = $this->photoFile($second);
        $this->actingAs($admin)->put(route('users.update', $staff), $form + ['remove_photo' => '1'])->assertRedirect();
        $this->assertNull($staff->fresh()->photo);
        $this->assertFileDoesNotExist($secondPath);
    }

    public function test_photo_must_be_an_image(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->post(route('users.store'), $this->userForm(['photo' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('photo');
        $this->assertNull(User::where('username', 'newcashier')->first());
    }

    public function test_only_admin_can_change_photos(): void
    {
        $pharmacist = $this->user('pharmacist');
        $this->actingAs($pharmacist)->post(route('users.store'), $this->userForm(['photo' => $this->png('a.png')]))->assertForbidden();
    }

    public function test_medicine_autocomplete_returns_matches_only(): void
    {
        $this->medicine('Paracetamol');
        $this->medicine('Amoxicillin');
        $inactive = $this->medicine('Parafin');
        $inactive->update(['is_active' => false]);

        $json = $this->actingAs($this->user('pharmacist'))->getJson('/purchases/medicines?q=para')
            ->assertOk()->json();

        $this->assertCount(1, $json);                       // Paracetamol only: not Amoxicillin, not the inactive one
        $this->assertStringContainsString('Paracetamol', $json[0]['label']);
        $this->assertArrayHasKey('id', $json[0]);
    }

    public function test_cashier_cannot_use_medicine_autocomplete(): void
    {
        $this->actingAs($this->user('cashier'))->getJson('/purchases/medicines?q=a')->assertForbidden();
    }

    public function test_live_results_container_is_on_search_pages(): void
    {
        $this->medicine('Paracetamol');
        $this->actingAs($this->user('admin'));
        foreach (['/medicines', '/suppliers', '/stock'] as $url) {
            $this->get($url)->assertOk()->assertSee('id="live-results"', false);
        }
        $this->get('/medicines?q=zzzz')->assertOk()->assertDontSee('Paracetamol');
    }
}
