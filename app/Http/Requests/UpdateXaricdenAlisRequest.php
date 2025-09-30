<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateXaricdenAlisRequest extends FormRequest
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
//        dd(request()->post('catdirilma_statusus_id'));
        return [
            'stok_id' => 'required|integer|exists:stocks,id',
            'catdirilma_statusus_id' => 'required|integer',
            'birinin_qiymeti' => 'required|numeric|min:0',
            'count' => 'required|numeric|min:0',
            'mehsulu_adina_qebul_eden_id' => 'required|integer|exists:mehsulu_adina_qebul_edens,id',
            'sifaris_verilme_tarixi' => 'required|date',
            'catdirilma_saytinda_beyan_olunma' => 'required|boolean',
            'catdirilma_qiymeti' => 'required|numeric|min:0',
            'gomruk_saytinda_beyan_olunma' => 'required|boolean',
            'gomruk_rusumu' => 'required|numeric|min:0',
            'selected_invoice_id' => request()->post('catdirilma_statusus_id') == 1 ? 'required|integer|exists:invoices,id' : 'nullable|integer|exists:invoices,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'stok_id' => 'Stok',
            'catdirilma_statusus_id' => 'Status',
            'birinin_qiymeti' => '1 -nin qiyməti',
            'count' => 'Miqdar',
            'mehsulu_adina_qebul_eden_id' => 'Məhsulu qəbul edən',
            'sifaris_verilme_tarixi' => 'Tarix',
            'catdirilma_saytinda_beyan_olunma' => 'Çatdırılma saytında bəyan',
            'catdirilma_qiymeti' => 'Çatdırılma qiyməti',
            'gomruk_saytinda_beyan_olunma' => 'Gömrük saytında bəyan olunma',
            'gomruk_rusumu' => 'Gömrük rüsumu',
            'selected_invoice_id' => 'Faktura',
        ];
    }
}
