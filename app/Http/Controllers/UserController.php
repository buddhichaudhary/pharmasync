<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** FR-02: the Admin manages users. Users are deactivated, never deleted (BR-01). */
class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::with('pharmacy')->orderBy('username')->get()]);
    }

    public function create(): View
    {
        return view('users.form', [
            'user'       => new User(['role' => 'cashier']),
            'pharmacies' => Pharmacy::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'username'      => trim($data['username']),
            'full_name'     => trim($data['full_name']),
            'role'          => $data['role'],
            'pharmacy_id'   => $data['role'] === 'admin' ? null : ($data['pharmacy_id'] ?? null),
            'password_hash' => $data['password'],   // hashed by the model cast
            'status'        => 'active',
        ]);

        // photo (create)
        if ($request->hasFile('photo')) {
            $user->storePhoto($request->file('photo'));
        }

        return redirect()->route('users.index')->with('success', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user'       => $user,
            'pharmacies' => Pharmacy::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $user->fill([
            'username'    => trim($data['username']),
            'full_name'   => trim($data['full_name']),
            'role'        => $data['role'],
            'pharmacy_id' => $data['role'] === 'admin' ? null : ($data['pharmacy_id'] ?? null),
        ]);

        if (!empty($data['password'])) {
            $user->password_hash = $data['password'];   // only when a new password was typed
        }
        $user->save();

        // photo (update)
        if ($request->boolean('remove_photo')) {
            $user->removePhoto();
        }
        if ($request->hasFile('photo')) {
            $user->storePhoto($request->file('photo'));
        }

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    /** Activate or deactivate. Cannot deactivate yourself or the last active Admin. */
    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        if ($user->isActive()) {
            $activeAdmins = User::where('role', 'admin')->where('status', 'active')->count();
            if ($user->isAdmin() && $activeAdmins <= 1) {
                return back()->with('error', 'There must be at least one active Admin.');
            }
            $user->update(['status' => 'inactive']);
            return back()->with('success', 'User deactivated.');
        }

        $user->update(['status' => 'active']);
        return back()->with('success', 'User activated.');
    }
}
