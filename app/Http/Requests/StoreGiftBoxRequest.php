<?php

namespace App\Http\Requests;

use App\Models\BoxSize;
use App\Services\GiftBoxService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreGiftBoxRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'box_size_id' => ['required', 'integer', Rule::exists('box_sizes', 'id')->where('is_active', true)],
            'box_style_id' => ['nullable', 'integer', Rule::exists('box_styles', 'id')->where('is_active', true)],
            'personalization_id' => ['nullable', 'integer', Rule::exists('personalization_options', 'id')->where('is_active', true)],
            'contents' => ['required', 'array', 'min:1'],
            'contents.*' => ['required', 'integer', 'min:1', 'max:20'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'personalization_text' => ['nullable', 'string', 'max:500'],
            'recipient_name' => ['nullable', 'string', 'max:100'],
            'gift_message' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'contents.required' => 'Add at least one item to your gift box.',
            'contents.min' => 'Add at least one item to your gift box.',
            'box_size_id.required' => 'Choose a box size.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $summary = app(GiftBoxService::class)->build(
                (int) $this->input('box_size_id'),
                $this->input('box_style_id') ? (int) $this->input('box_style_id') : null,
                $this->input('personalization_id') ? (int) $this->input('personalization_id') : null,
                $this->input('contents', []),
            );

            if (! $summary['fits']) {
                $validator->errors()->add(
                    'contents',
                    "The {$summary['box_size']->name} box fits {$summary['capacity']} items, but you picked {$summary['item_count']}. Choose a bigger box or remove an item."
                );
            }

            if ($summary['item_count'] === 0) {
                $validator->errors()->add('contents', 'None of the items you picked are in stock.');
            }

            $option = $summary['personalization'];
            $text = $this->input('personalization_text');

            if ($option && $option->max_length && $text && mb_strlen($text) > $option->max_length) {
                $validator->errors()->add(
                    'personalization_text',
                    "The {$option->name} is limited to {$option->max_length} characters."
                );
            }

            if ($option?->type === 'name' && $this->filled('recipient_name') && mb_strlen($this->input('recipient_name')) > 100) {
                $validator->errors()->add('recipient_name', 'That name is too long to engrave.');
            }
        });
    }
}
