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

        foreach ($rules['operators'] as $operatorKey => $operatorData) {
            $regex = is_array($operatorData) ? ($operatorData['regex'] ?? null) : $operatorData;

            if ($regex && preg_match($regex, $phone)) {
                return $operatorKey;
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

    public function getFlag($country = null)
    {
        $country = $country ?: Config::get('phone-checker.default_country');
        return Config::get("phone-checker.countries.{$country}.flag");
    }

    public function getName($country = null)
    {
        $country = $country ?: Config::get('phone-checker.default_country');
        return Config::get("phone-checker.countries.{$country}.name");
    }

    public function getCountryCode($country = null)
    {
        $country = $country ?: Config::get('phone-checker.default_country');
        return Config::get("phone-checker.countries.{$country}.country_code");
    }

    public function getOperatorName($phone, $country = null)
    {
        $operatorKey = $this->getOperator($phone, $country);

        if ($operatorKey === 'Unknown') {
            return 'Unknown';
        }

        $country = $country ?: Config::get('phone-checker.default_country');
        $operatorData = Config::get("phone-checker.countries.{$country}.operators.{$operatorKey}");

        if (is_array($operatorData)) {
            return $operatorData['name'] ?? $operatorKey;
        }

        return $operatorKey;
    }

    public function getOperatorLogo($phone, $country = null)
    {
        $operatorKey = $this->getOperator($phone, $country);

        if ($operatorKey === 'Unknown') {
            return null;
        }

        $country = $country ?: Config::get('phone-checker.default_country');
        $operatorData = Config::get("phone-checker.countries.{$country}.operators.{$operatorKey}");

        if (is_array($operatorData)) {
            return $operatorData['logo'] ?? null;
        }

        return null;
    }

    protected function sanitize($phone)
    {
        return preg_replace('/[^0-9+]/', '', $phone);
    }

    /**
     * Get grouped information about a phone number.
     *
     * @param string $phone
     * @param string|null $country
     * @return array
     */
    public function getInfo(string $phone, ?string $country = null): array
    {
        // Automatically detect country if not provided
        $country = $country ?: $this->getCountry($phone);
        
        // If still unknown (e.g., getCountry returned Unknown), fallback to default
        if ($country === 'Unknown') {
            $country = Config::get('phone-checker.default_country');
        }

        $isValid = $this->check($phone, $country);

        if (!$isValid) {
            return [
                'phone'    => $this->sanitize($phone),
                'is_valid' => false,
                'message'  => 'invalid number',
            ];
        }

        return [
            'phone'    => $this->sanitize($phone),
            'country'  => $this->getName($country),
            'iso'      => $country,
            'flag'     => $this->getFlag($country),
            'code'     => $this->getCountryCode($country),
            'operator' => $this->getOperatorName($phone, $country),
            'logo'     => $this->getOperatorLogo($phone, $country),
            'is_valid' => true,
        ];
    }
}
