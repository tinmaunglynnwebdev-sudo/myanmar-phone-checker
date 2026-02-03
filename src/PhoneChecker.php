<?php

namespace Reusable\PhoneChecker;

use Illuminate\Support\Facades\Config;

class PhoneChecker
{
    public function check($phone, $country = null)
    {
        $country = $country ?: Config::get('phone-checker.default_country');
        $rules = Config::get('phone-checker.countries.' . $country);

        if (!$rules) {
            return false;
        }

        return (bool) preg_match($rules['regex'], $this->sanitize($phone));
    }

    public function getOperator($phone, $country = null)
    {
        $country = $country ?: Config::get('phone-checker.default_country');
        $rules = Config::get('phone-checker.countries.' . $country);

        if (!$rules || !isset($rules['operators'])) {
            return 'Unknown';
        }

        $phone = $this->sanitize($phone);

        foreach ($rules['operators'] as $operator => $regex) {
            if (preg_match($regex, $phone)) {
                return $operator;
            }
        }

        return 'Unknown';
    }

    public function getCountry($phone)
    {
        $phone = $this->sanitize($phone);
        $countries = Config::get('phone-checker.countries');

        foreach ($countries as $code => $rules) {
            if (isset($rules['regex']) && preg_match($rules['regex'], $phone)) {
                return $code;
            }
        }

        return 'Unknown';
    }

    protected function sanitize($phone)
    {
        return preg_replace('/[^0-9+]/', '', $phone);
    }
}
