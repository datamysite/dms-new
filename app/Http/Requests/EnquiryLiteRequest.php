<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnquiryLiteRequest extends FormRequest
{

    public function messages(): array
    {
        return ['name.regex' => EnquiryRequest::NAME_MESSAGE];
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email:rfc,dns',
            'name' => EnquiryRequest::NAME_RULES,
            'phone' => ['required', 'regex:/^\+[0-9]{7,14}$/'],
            
        ];
    }
}
