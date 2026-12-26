<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // guarded by 'permission:suppliers.manage'
    }

    public function rules(): array
    {
        $id = $this->route('supplier')?->supplier_id;

        return [
            'name'    => ['required', 'string', 'max:150', Rule::unique('suppliers', 'name')->ignore($id, 'supplier_id')],
            'contact' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }
}
