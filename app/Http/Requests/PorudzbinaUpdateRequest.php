<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PorudzbinaUpdateRequest extends FormRequest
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
            'zaliha_id' => ['required', 'integer', 'exists:zalihas,id'],
            'kupac_id' => ['required', 'integer', 'exists:users,id'],
            'vozac_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['required', 'in:kreirana,potvrdjena,u_transportu,isporucena,neuspesna,otkazana'],
            'adresa_isporuke' => ['required', 'string'],
            'porucena_kolicina' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
        ];
    }
}
