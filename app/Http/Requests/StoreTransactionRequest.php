<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'invoice_date' => ['required', 'date'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.product_id' => ['required', 'exists:products,id'],
            'details.*.qty' => ['required', 'integer', 'min:1'],
            'details.*.price' => ['required', 'numeric', 'min:0'],
            'details.*.disc_1' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'details.*.disc_2' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'details.*.disc_3' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'details.required' => 'Add at least one product detail.',
            'details.min' => 'Add at least one product detail.',
            'details.*.product_id.required' => 'Select a product for every detail row.',
            'details.*.qty.min' => 'Quantity must be at least 1.',
        ];
    }
}
