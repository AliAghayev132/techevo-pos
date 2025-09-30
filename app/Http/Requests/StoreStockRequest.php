<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockRequest extends FormRequest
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
//        dd(request()->post());
        if (request()->has('action') && request()->post('action') == 'update') {
            return [
                'stock_id'=>'required|exists:stocks,id',
                'model'=>'required|max:100',
                'xususiyyetler'=>'required|max:100',
                'nagd'=>'required|numeric|between:0,100000',
                'birkart'=>'required|numeric|between:0,100000',
                'barcode'=>[
                    'required',
                    Rule::unique('stocks','mehsulun_kodu')->where(function ($query) {
                        return $query->where('id','!=',request()->stock_id);
                    })
                ],
            ];
        }

        return [
            'model'=>'required|max:100',
            'xususiyyetler'=>'required|max:100',
            'nagd'=>'required|numeric|between:0,100000',
            'birkart'=>'required|numeric|between:0,100000',
            'barcode'=>'required|unique:stocks,mehsulun_kodu',
        ];
    }

    public function attributes(): array
    {
        return [
            'model'=>'Model',
            'xususiyyetler'=>'Xüsusiyyətlər',
            'nagd'=>'Nağd',
            'birbank'=>'Birbank',
            'barcode'=>'Barcode',
        ];
    }
}
