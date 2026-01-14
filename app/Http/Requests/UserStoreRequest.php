<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'ime_prezime' => ['required', 'string', 'max:255'],
            'broj_telefona' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:users'],
            'name' => ['required', 'string', 'unique:users', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,kupac,vozac,radnik'],
        ];
    }
}
