<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locale_id' => 'sometimes|exists:locales,id',
            'tag_id' => 'sometimes|exists:tags,id',
            'key' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
        ];
    }
}