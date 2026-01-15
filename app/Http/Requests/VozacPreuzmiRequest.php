<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VozacPreuzmiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'vozac';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:potvrdjena,u_transportu,isporucena,neuspesna,otkazana'],
        ];
    }
}
