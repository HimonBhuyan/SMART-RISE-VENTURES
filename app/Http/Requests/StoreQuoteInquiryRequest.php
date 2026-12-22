<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company_name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'facility_type' => ['required', 'string', 'max:100'],
            'area_sqft' => ['nullable', 'string', 'max:80'],
            'selected_services' => ['required', 'array', 'min:1'],
            'selected_services.*' => ['required', 'string', 'max:120'],
            'timeline' => ['required', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'selected_services.required' => 'Please select at least one facility service for your inquiry.',
            'selected_services.min' => 'Please select at least one facility service for your inquiry.',
            'phone.regex' => 'Enter a valid contact phone number (digits, spaces, +, or hyphens).',
        ];
    }
}
