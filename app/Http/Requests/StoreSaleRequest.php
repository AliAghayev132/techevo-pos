<?php

namespace App\Http\Requests;

use App\Models\Stock;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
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
        $stock = Stock::where('mehsulun_kodu', request()->post('search_product'))->firstOrFail();
        return [
            'customer_id' => 'required|exists:customers,id',
            'search_product' => 'required|exists:stocks,mehsulun_kodu',
            'count' => 'required|integer|between:1,' . $stock->say,
            'cost' => 'required|numeric|between:1,100000',
            'description' => 'nullable|max:2000',
            'receipt_no' => 'required|integer',
            'serialNumbers' => 'required|array',
            'serialNumbers.*' => 'nullable|max:50'
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'Müştəri',
            'search_product' => 'Barcode',
            'count' => 'Miqdar',
            'cost' => 'Qiymət',
            'description' => 'Faktura',
            'receipt_no' => 'Qəbz nömrəsi',
        ];
    }

    public function messages(): array
    {
        $messages = [];
        if (request()->has('serialNumbers')){
            foreach (request('serialNumbers') as $key => $serialNumber) {
                $messages['serialNumbers.' . $key] = 'SN ' . ($key + 1) . ' mütləqdir';
            }
        }

        return $messages;
    }
}
