<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParketUpdateRequest extends FormRequest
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
            'vrsta_drveta' => ['required', 'string'],
            'klasa_parketa' => ['required', 'in:A,B,C'],
            'boja' => ['required', 'string'],
            'vrsta' => ['required', 'string'],
            'cena_po_m2' => ['required', 'numeric', 'min:0'],
        ];
    }
}
