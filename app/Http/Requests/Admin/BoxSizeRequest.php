<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BoxSizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $boxSizeId = $this->route('box_size')?->id;

        return [
            'name' => ['required', 'string', 'max:40'],
            'slug' => ['nullable', 'string', 'max:50', Rule::unique('box_sizes', 'slug')->ignore($boxSizeId)],
            'label' => ['nullable', 'string', 'max:40'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'dimensions' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
