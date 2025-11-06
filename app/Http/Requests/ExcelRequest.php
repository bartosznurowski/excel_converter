<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExcelRequest extends FormRequest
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
            'cell' => [
                'required',
                'regex:/^[A-Z]+[0-9]+$/i'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'cell.required' => 'Pole jest wymagane.',
            'cell.regex' => 'Nieprawidłowy format. Użyj np. A1, B10, AA300.'
        ];
    }
}
