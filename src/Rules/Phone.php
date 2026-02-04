<?php

namespace Reusable\PhoneChecker\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Reusable\PhoneChecker\Facades\PhoneChecker;

class Phone implements ValidationRule
{
    protected ?int $minLength = null;
    protected ?int $maxLength = null;
    protected ?string $operator = null;

    /**
     * Create a new rule instance.
     */
    public function __construct(protected ?string $country = null)
    {
    }

    /**
     * Set the minimum length of the phone number.
     */
    public function min(int $length): self
    {
        $this->minLength = $length;
        return $this;
    }

    /**
     * Set the maximum length of the phone number.
     */
    public function max(int $length): self
    {
        $this->maxLength = $length;
        return $this;
    }

    /**
     * Set the required operator for the phone number.
     */
    public function operator(string $operator): self
    {
        $this->operator = $operator;
        return $this;
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $country = $this->country ?: config('phone-checker.default_country');
        $config = config("phone-checker.countries.{$country}");

        if (! PhoneChecker::check($value, $this->country)) {
            $fail("The :attribute must be a valid phone number.");
            return;
        }

        $sanitized = $this->sanitize($value);
        $length = strlen($sanitized);

        $min = $this->minLength ?? ($config['min_length'] ?? null);
        $max = $this->maxLength ?? ($config['max_length'] ?? null);

        if ($min !== null && $length < $min) {
            $fail("The :attribute must be at least {$min} digits.");
        }

        if ($max !== null && $length > $max) {
            $fail("The :attribute must not exceed {$max} digits.");
        }

        if ($this->operator !== null) {
            $detectedOperator = PhoneChecker::getOperator($value, $this->country);
            if (strcasecmp($detectedOperator, $this->operator) !== 0) {
                $fail("The :attribute must be a {$this->operator} phone number.");
            }
        }
    }

    /**
     * Sanitize the phone number for length check.
     */
    protected function sanitize($phone): string
    {
        return preg_replace('/[^0-9]/', '', $phone);
    }
}
