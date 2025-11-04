<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CustomRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Apply the uppercase rule only for specific fields (e.g., name, city)
        if (in_array($attribute, ['name', 'city']) && strtoupper($value) != $value) {
            $fail('The :attribute must be uppercase.');
        }

        // Email validation (Laravel's built-in email rule can do this, but we'll keep it for custom behavior)
        if ($attribute === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $fail('The :attribute must be a valid email address.');
        }
    }
}
