<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BoxStyleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $boxStyleId = $this->route('box_style')?->id;

        return [
            'name' => ['required', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:70', Rule::unique('box_styles', 'slug')->ignore($boxStyleId)],
            'description' => ['nullable', 'string', 'max:500'],
            'material' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'string', 'max:255'],
            'price_adjustment' => ['required', 'numeric', 'min:0', 'max:99999'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
