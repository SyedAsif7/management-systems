<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidPhone implements Rule
{
    protected $message = 'Please enter a valid 10 to 15 digit phone number (digits only, optional + country code).';

    /**
     * Allow only digits, spaces, hyphens, parentheses, and optional leading +.
     * Letters are strictly forbidden and total digits must be 10..15 (E.164).
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (!is_string($value)) {
            return false;
        }

        $phone = trim($value);
        if ($phone === '') {
            return false;
        }

        if (!preg_match('/^\+?[0-9][0-9\s\-()]{8,19}$/', $phone)) {
            $this->message = 'Phone number must contain only digits (10–15 digits) with an optional + country code — letters are not allowed.';
            return false;
        }

        $digits = preg_replace('/\D/', '', $phone);
        $len = strlen($digits);
        $hasPlus = strpos($phone, '+') === 0;
        if ($len < 10 || $len > ($hasPlus ? 15 : 12)) {
            $this->message = $hasPlus
                ? 'International phone numbers must have between 10 and 15 digits.'
                : 'Please enter a valid 10 to 12 digit phone number (or start with + for international numbers).';
            return false;
        }

        // Reject obvious dummy/repeated digit strings such as 0000000000 or 9999999999
        if (preg_match('/^(\d)\1{7,}$/', $digits)) {
            $this->message = 'Please enter an authentic mobile or WhatsApp number.';
            return false;
        }

        return true;
    }

    public function message()
    {
        return $this->message;
    }
}
