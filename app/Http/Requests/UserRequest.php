<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation for adding and editing a user. Used by both store() and update(). */
class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // the 'role:admin' route middleware already guards these routes
    }

    public function rules(): array
    {
        $editing = $this->route('user');   // a User when editing, null when creating
        $id = $editing?->user_id;

        return [
            'username'    => ['required', 'regex:/^[A-Za-z0-9_.-]{3,50}$/', Rule::unique('users', 'username')->ignore($id, 'user_id')],
            'full_name'   => ['required', 'string', 'max:100'],
            'role'        => ['required', Rule::in(User::ROLES)],
            'pharmacy_id' => [Rule::requiredIf(fn () => $this->input('role') !== 'admin'), 'nullable', 'integer', 'exists:pharmacies,pharmacy_id'],
            'password'    => [$editing ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.regex'       => 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.',
            'username.unique'      => 'This username is already taken.',
            'pharmacy_id.required' => 'Pharmacist and Cashier must be assigned to a pharmacy.',
            'password.min'         => 'Password must be at least 8 characters.',
        ];
    }
}
