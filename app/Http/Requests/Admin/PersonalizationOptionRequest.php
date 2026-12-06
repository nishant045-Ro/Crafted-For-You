<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PersonalizationOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $optionId = $this->route('personalization_option')?->id;

        return [
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:90', Rule::unique('personalization_options', 'slug')->ignore($optionId)],
            'description' => ['nullable', 'string', 'max:500'],
            'type' => ['required', Rule::in(['message', 'name', 'photo', 'date'])],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'max_length' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
