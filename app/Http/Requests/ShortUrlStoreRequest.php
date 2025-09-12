<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShortUrlStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'url' => 'required|url|max:2000'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
