<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckVoucherRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'flightNumber' => ['required', 'string'],
            'date' => ['required', 'string', 'date_format:Y-m-d'],
        ];
    }

    public function messages(): array
    {
        return [
            'flightNumber.required' => 'The flight number is required.',
            'date.required' => 'The date is required.',
            'date.date_format' => 'The date must be in YYYY-MM-DD format.',
        ];
    }
}
