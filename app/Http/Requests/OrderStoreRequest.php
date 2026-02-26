<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id' => [
                'required',
                'exists:addresses,id',
                function ($attribute, $value, $fail) {
                    if ($this->user()->addresses()->where('id', $value)->doesntExist()) {
                        $fail('The selected address does not belong to you.');
                    }
                },
            ],
        ];
    }
}
