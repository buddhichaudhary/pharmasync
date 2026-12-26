<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // guarded by 'permission:medicines.manage'
    }

    public function rules(): array
    {
        $id = $this->route('medicine')?->medicine_id;

        return [
            'category_id'   => ['required', 'integer', 'exists:categories,category_id'],
            'name'          => ['required', 'string', 'max:150',
                Rule::unique('medicines', 'name')
                    ->where('strength', trim((string) $this->input('strength')))
                    ->where('dosage_form', trim((string) $this->input('dosage_form')))
                    ->ignore($id, 'medicine_id')],
            'generic_name'  => ['nullable', 'string', 'max:150'],
            'dosage_form'   => ['required', 'string', 'max:50'],
            'strength'      => ['required', 'string', 'max:50'],
            'unit'          => ['required', 'string', 'max:30'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'This medicine with the same strength and form already exists.'];
    }
}
