<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locale_id' => 'required|exists:locales,id',
            'tag_id' => 'required|exists:tags,id',
            'key' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }
}