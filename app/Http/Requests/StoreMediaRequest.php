<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:150', 'unique:media,title'],
            'description' => ['required', 'string', 'max:5000'],
            'year' => ['required', 'integer', 'between:1900,' . (now()->year + 5)],
            'genre' => ['required', 'string', 'max:100'],
            'episodes' => ['required', 'integer', 'min:1'],
        ];
    }
}
