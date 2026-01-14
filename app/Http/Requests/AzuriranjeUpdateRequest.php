<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AzuriranjeUpdateRequest extends FormRequest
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
            'parket_id' => ['required', 'integer', 'exists:parkets,id'],
            'vlasnik_id' => ['required', 'integer', 'exists:users,id'],
            'polje' => ['required', 'string'],
            'stara_vrednost' => ['nullable', 'string'],
            'nova_vrednost' => ['nullable', 'string'],
            'vreme_azuriranja' => ['required'],
        ];
    }
}
