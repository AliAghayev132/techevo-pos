<?php

namespace App\Http\Requests;

use App\Models\KassaEmeliyyatlari;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKassaHesabatiRequest extends FormRequest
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
        $kassa_emeliyyat_ids = KassaEmeliyyatlari::pluck('id')->toArray();
        $rules = [
            'kassa_emeliyyatlari_id' => ['required', Rule::in($kassa_emeliyyat_ids)],
            'amount' => 'required|numeric|between:0,1000000',
            'description' => 'nullable|max:10000'
        ];

        if (request('kassa_emeliyyatlari_id') == 6) {
            $rules['user_id'] = 'required|exists:users,id';
            $rules['satis_qiymeti'] = 'required|numeric|between:0,1000000|gt:amount';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'satis_qiymeti.gt' => 'Satış qiyməti maya qiyətindən çox olmalıdır'
        ];
    }

    public function attributes(): array
    {
        $attributes = [
            'kassa_emeliyyatlari_id' => 'Əməliyyat',
            'amount' => 'Pul',
            'description' => 'Təsvir'
        ];

        if (request('kassa_emeliyyatlari_id') == 6) {
            $attributes['user_id'] = 'İşçi';
            $attributes['satis_qiymeti'] = 'Satış qiyməti';
        }

        return $attributes;
    }
}
