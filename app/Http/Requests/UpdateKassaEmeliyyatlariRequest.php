<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKassaEmeliyyatlariRequest extends FormRequest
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
            'emeliyyat_adi'=>[
                'required',
                'max:100',
                Rule::unique('kassa_emeliyyatlaris','emeliyyat_adi')->where(function ($query) {
                    return $query->where('deleted','=',0)
                        ->where('id','!=',request()->segment(3));
                })
            ],
            'input_output'=>[
                'required',
                Rule::in([1,2])
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'emeliyyat_adi'=>'Əməliyyat adı',
            'input_output'=>'Giriş/Çıxış'
        ];
    }
}
