<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/[\x00-\x1f\x7f]/u'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9() .-]+$/D', function ($attribute, $value, $fail) {
                $digits = preg_replace('/\D/', '', $value);
                if (strlen($digits) < 7 || strlen($digits) > 15) {
                    $fail('The phone number must contain 7–15 digits.');
                }
            }],
        ];
    }
}
