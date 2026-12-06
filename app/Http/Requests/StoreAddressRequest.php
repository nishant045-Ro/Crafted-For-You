<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:30'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^(97|98)\d{8}$/'],
            'province' => ['required', 'string', 'max:60'],
            'district' => ['required', 'string', 'max:60'],
            'municipality' => ['nullable', 'string', 'max:80'],
            'ward_no' => ['nullable', 'string', 'max:10'],
            'street' => ['required', 'string', 'max:200'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.',
            'recipient_name.required' => 'Who is this gift for?',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => 'mobile number',
        ];
    }
}
