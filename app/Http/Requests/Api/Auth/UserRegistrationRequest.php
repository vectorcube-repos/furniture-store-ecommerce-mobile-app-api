<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UserRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:128',
            'email' => 'required|string|email|max:128|unique:users',
            //'phone' => 'required|string|max:10|unique:users',
            'password' => 'required|string|min:8',
        ];
    }

    public function getData(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => rand(1000000000, 9999999999),
            'password' => $this->password,
        ];
    }

    /**
     * Get the response for a failed validation attempt.
     *
     * @param array $errors
     * @return \Illuminate\Http\JsonResponse
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new ValidationException($validator, response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ], 422));
    }
}
