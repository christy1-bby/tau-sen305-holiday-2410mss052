<?php

namespace App\Http\Requests\Api;

class StoreCommentRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000'],
        ];
    }
}
