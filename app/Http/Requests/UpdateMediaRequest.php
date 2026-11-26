<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['title', 'description', 'genre'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => trim($this->input($field))]);
            }
        }
    }

    public function rules(): array
    {
        $media = $this->route('media');

        return [
            'title' => ['sometimes', 'required', 'string', 'max:150', Rule::unique('media', 'title')->ignore($media)],
            'description' => ['sometimes', 'required', 'string', 'max:5000'],
            'year' => ['sometimes', 'required', 'integer', 'between:1900,' . (now()->year + 5)],
            'genre' => ['sometimes', 'required', 'string', 'max:100'],
            'episodes' => ['sometimes', 'required', 'integer', 'min:1'],
        ];
    }
}
