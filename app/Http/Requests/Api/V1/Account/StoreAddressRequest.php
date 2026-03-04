<?php

namespace App\Http\Requests\Api\V1\Account;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:home,office'],
            'address' => ['required', 'string'],
            'area' => ['nullable', 'string', 'max:190'],
            'post_code' => ['nullable', 'string', 'max:40'],
        ];
    }
}
