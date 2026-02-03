<?php

namespace Reusable\PhoneChecker\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Reusable\PhoneChecker\Facades\PhoneChecker;

class Phone implements ValidationRule
{
    /**
     * Create a new rule instance.
     */
    public function __construct(protected ?string $country = null)
    {
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! PhoneChecker::check($value, $this->country)) {
            $fail("The :attribute must be a valid phone number.");
        }
    }
}
