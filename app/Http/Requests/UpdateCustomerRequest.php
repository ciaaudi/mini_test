<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')?->id;

        return [
            'customer_code' => ['required', 'string', 'max:50', 'alpha_num', Rule::unique('customers', 'customer_code')->ignore($customerId)],
            'customer_name' => ['required', 'string', 'max:255'],
            'full_address' => ['required', 'string'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'village' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_code.alpha_num' => 'Customer code may only contain letters and numbers.',
        ];
    }
}
