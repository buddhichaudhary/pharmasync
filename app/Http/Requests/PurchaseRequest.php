<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // guarded by 'permission:purchases.manage'
    }

    public function rules(): array
    {
        return [
            'pharmacy_id'           => ['nullable', 'integer'],   // only used for Admin; others are forced to their own
            'supplier_id'           => ['required', 'integer', 'exists:suppliers,supplier_id'],
            'purchase_date'         => ['required', 'date', 'before_or_equal:today'],
            'items'                 => ['required', 'array', 'min:1', 'max:100'],
            'items.*.medicine_id'   => ['required', 'integer', 'exists:medicines,medicine_id'],
            'items.*.batch_no'      => ['required', 'string', 'max:50'],
            'items.*.quantity'      => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.cost_price'    => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'items.*.expiry_date'   => ['required', 'date', 'after:today'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items.*.medicine_id' => 'medicine', 'items.*.batch_no' => 'batch number',
            'items.*.quantity' => 'quantity', 'items.*.cost_price' => 'cost price', 'items.*.expiry_date' => 'expiry date',
        ];
    }
}
