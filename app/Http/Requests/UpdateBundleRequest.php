<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBundleRequest extends FormRequest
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
        $rules = [];
        if (request()->has('name')) {
            $rules['name'] = [
                'required',
                Rule::unique('bundles', 'name')->where(function ($query) {
                    return $query->where('id', '!=', request()->segment(3));
                })
            ];
        } else {
            $rules['bundle_stocks'] = 'required|array';
            $rules['bundle_stocks.*.quantity'] = 'required|numeric|between:0,1000000';
            $rules['bundle_stocks.*.cost'] = 'required|numeric|between:0,1000000';
            $rules['bundle_stocks.*.bundle_stock_id'] = 'required|integer|exists:stocks,id';
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = [];
        if (request()->has('name')) {
            $attributes['name'] = 'Stend adı';
        } else {
            $attributes['bundle_stocks'] = 'Stok';
            $attributes['bundle_stocks.*.quantity'] = 'Miqdar';
            $attributes['bundle_stocks.*.cost'] = 'Qiymət';
            $attributes['bundle_stocks.*.bundle_stock_id'] = 'Stok';
        }

        return $attributes;
    }
}
