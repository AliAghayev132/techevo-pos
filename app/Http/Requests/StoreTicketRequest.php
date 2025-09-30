<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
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
    public function rules(Request $request): array
    {
        $rules = [
            'name' => 'required|max:20',
            'last_name' => 'required|max:20',
            'birthday' => 'nullable|date',
            'problem_id' => 'required|array',
            'problem_id.*' => 'exists:problems,id',
            'status_id' => 'required|exists:statuses,id',
            'cost' => 'required|numeric|min:0',
            'maya' => 'required|numeric|min:0',
            'description' => 'nullable|max:20000',
        ];

        if (\request('ticket_id') == '') {
            $rules['phone'] = 'required|max:20';
        } else {
            $ticket = Ticket::whereId(\request('ticket_id'))->firstOrFail();

            $rules['phone'] = [
                'phone' => [
                    'required',
                    'max:20',
                    Rule::unique('customers', 'phone')->where(function ($query) use ($ticket) {
                        return $query->where('id', '!=', $ticket->customer_id);
                    })
                ],
            ];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'phone' => 'Telefon',
            'name' => 'Ad',
            'last_name' => 'Soyad',
            'birthday' => 'Doğum günü',
            'problem_id' => 'Problemlər',
            'status_id' => 'Status',
            'cost' => 'Qiymət',
            'maya' => 'Maya',
            'description' => 'Məlumat',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace("/[^0-9]/", "", request('phone'))
        ]);
    }
}
