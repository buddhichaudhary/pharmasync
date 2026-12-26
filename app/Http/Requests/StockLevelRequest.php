<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockLevelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // guarded by 'permission:stock.manage'
    }

    public function rules(): array
    {
        return [
            'pharmacy_id' => ['nullable', 'integer'],
            'min_level'   => ['required', 'integer', 'min:0', 'max:1000000'],
            'max_level'   => ['required', 'integer', 'min:0', 'max:1000000', 'gte:min_level'],
        ];
    }

    public function messages(): array
    {
        return ['max_level.gte' => 'Maximum level must be equal to or more than the minimum level.'];
    }
}
