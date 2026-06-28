<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purchase_date' => ['required', 'date'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.product_id' => ['required', 'exists:products,id'],
            'details.*.qty' => ['required', 'integer', 'min:1'],
            'details.*.cost_price' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'details.required' => 'Add at least one purchase detail.',
            'details.min' => 'Add at least one purchase detail.',
            'details.*.product_id.required' => 'Select a product for every detail row.',
            'details.*.qty.min' => 'Quantity must be at least 1.',
        ];
    }
}
