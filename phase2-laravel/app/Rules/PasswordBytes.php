<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordBytes implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || strlen($value) > 72 || preg_match('/[\x00-\x1f\x7f]/', $value)) {
            $fail('Use at most 72 bytes without control characters.');
        }
    }
}
