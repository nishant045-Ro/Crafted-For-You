<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $order = $this->route('order');

        return [
            'status' => [
                'required',
                Rule::in(array_keys(config('crafted.order_statuses'))),
                Rule::in($order?->allowedTransitions() ?? []),
            ],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'That status change is not allowed from the current status.',
        ];
    }
}
