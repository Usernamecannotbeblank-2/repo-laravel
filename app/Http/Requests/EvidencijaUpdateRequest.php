<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvidencijaUpdateRequest extends FormRequest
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
            'radnik_id' => ['required', 'integer', 'exists:users,id'],
            'zaliha_id' => ['required', 'integer', 'exists:zalihas,id'],
            'vreme_azuriranja' => ['required'],
        ];
    }
}
