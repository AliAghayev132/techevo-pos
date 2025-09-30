<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'phone' => ['required', 'regex:/^\d{2}-\d{3}-\d{2}-\d{2}$/'],
            'birthday' => 'nullable|date',
            'customer_origin_id' => 'nullable|exists:customer_origins,id'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Müştəri adı',
            'last_name' => 'Müştəri soyadı',
            'phone' => 'Telefon',
            'birthday' => 'Tarix',
            'customer_origin_id' => 'Mənbə'
        ];
    }

    public function messages()
    {
        return [
            'phone.regex' => 'Telefon nömrəsi "55-555-55-55" formatında olmalıdır.'
        ];
    }

}
