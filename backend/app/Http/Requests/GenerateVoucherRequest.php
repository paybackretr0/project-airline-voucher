<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateVoucherRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'id' => ['required', 'string'],
            'flightNumber' => ['required', 'string'],
            'date' => ['required', 'string', 'date_format:Y-m-d'],
            'aircraft' => ['required', 'string', 'in:ATR,Airbus 320,Boeing 737 Max'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The crew name is required.',
            'id.required' => 'The crew ID is required.',
            'flightNumber.required' => 'The flight number is required.',
            'date.required' => 'The date is required.',
            'date.date_format' => 'The date must be in YYYY-MM-DD format.',
            'aircraft.required' => 'The aircraft type is required.',
            'aircraft.in' => 'Aircraft type must be one of: ATR, Airbus 320, Boeing 737 Max.',
        ];
    }
}