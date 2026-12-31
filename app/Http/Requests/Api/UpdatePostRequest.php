<?php

namespace App\Http\Requests\Api;

/**
 * Used for both PUT and PATCH, so every field is optional.
 */
class UpdatePostRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'body' => ['sometimes', 'required', 'string'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'status' => ['sometimes', 'required', 'in:draft,published'],
        ];
    }
}
