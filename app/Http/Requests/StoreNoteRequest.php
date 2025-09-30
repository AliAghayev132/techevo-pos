<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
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
        if (!request()->has('action') || (request()->has('action') && request('action') != 'delete')) {
            $rules = [
                'note' => 'required|max:220'
            ];
        }

        if (request()->has('action')) {
            $rules['id'] = 'required|exists:notes,id';
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'note' => 'Qeyd',
            'id' => 'Qeyd nömrəsi',
        ];
    }
}
