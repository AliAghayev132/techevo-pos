<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInputProductRequest extends FormRequest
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
            'search_product' => 'required|exists:stocks,mehsulun_kodu',
            'count' => 'required|integer|between:1,100000',
            'maya_deyeri' => 'required|numeric|between:1,100000',
            'invoice_id' => 'required|exists:invoices,id'
        ];
    }

    public function attributes(): array
    {
        return [
            'search_product' => 'Barcode',
            'count' => 'Say',
            'maya_deyeri' => 'Maya dəyəri',
            'invoice_id' => 'Faktura',
        ];
    }
}
