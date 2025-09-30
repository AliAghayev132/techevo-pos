<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMehsuluAdinaQebulEdenRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'full_name'=>'required|max:50',
            'fin'=>'required|max:50',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name'=>'Tam ad',
            'fin'=>'FİN'
        ];
    }
}
