<?php

namespace Reusable\PhoneChecker\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool check(string $phone, string|null $country = null)
 * @method static string getOperator(string $phone, string|null $country = null)
 * @method static string getCountry(string $phone)
 *
 * @see \Reusable\PhoneChecker\PhoneChecker
 */
class PhoneChecker extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'phone-checker';
    }
}
