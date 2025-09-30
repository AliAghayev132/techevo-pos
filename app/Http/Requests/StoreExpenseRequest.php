<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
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
            'expense_type_id' => 'required|exists:expense_types,id',
            'expense_amount' => 'required|numeric|between:0,100000',
            'expense_date' => 'required|date'
        ];
    }

    public function attributes(): array
    {
        return [
            'expense_type_id' => 'Xərcin növü',
            'expense_amount' => 'Xərcin miqdarı',
            'expense_date' => 'Xərclənmə tarixi',
        ];
    }
}
