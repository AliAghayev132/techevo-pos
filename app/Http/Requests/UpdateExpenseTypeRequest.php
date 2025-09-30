<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseTypeRequest extends FormRequest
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
            'problem'=>[
                'required',
                'max:30',
                Rule::unique('expense_types','name')->where(function ($query) {
                    return $query->where('deleted','=',0)
                        ->where('id','!=',request()->segment(2));
                })
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'problem'=>'Xərcin adı'
        ];
    }
}
