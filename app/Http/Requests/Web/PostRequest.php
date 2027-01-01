<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

/** Validation for creating and editing a post on the website. */
class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked with the PostPolicy
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'status' => ['required', 'in:draft,published'],
        ];
    }
}
