<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StudentRequest extends FormRequest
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
            'name'   => 'required|string|min:2|max:255|regex:/^[a-zA-Z\s\'-]+$/',
            'phone'  => 'string|min:10|max:10|unique:students,phone',
            'email'  => 'string|email|max:255|unique:students,email',
            'bio'    => 'string|min:10|max:10000',
            'bucket' => 'required|in:community,crowd,curious,convinced,committed,commissioned,unknown',
        ];
    }
}
