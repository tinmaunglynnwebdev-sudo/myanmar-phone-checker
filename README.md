# Phone Checker for Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)
[![Total Downloads](https://img.shields.io/packagist/dt/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)
[![License](https://img.shields.io/packagist/l/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)
[![Tests](https://img.shields.io/github/actions/workflow/status/tinmaunglynnwebdev-sudo/phone-checker-laravel/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/tinmaunglynnwebdev-sudo/phone-checker-laravel/actions)

A sophisticated, highly configurable phone number validation and identification package for Laravel. Designed for precision, it handles sanitization, validation, and advanced metadata extraction like operator and country detection.

## 🚀 Features

- **Global Validation**: Precision rules for Myanmar (MM), Thailand (TH), Japan (JP), United States (US), China (CN), Vietnam (VN), and United Kingdom (GB).
- **Operator Detection**: Specialized detection for Myanmar carriers (MPT, ATOM, U9/Ooredoo, Mytel).
- **Country Identification**: Automatically resolve the country from any given phone number.
- **Smart Sanitization**: Robustly handles common formatting characters (`-`, ` ` , `( )`) before processing.
- **E.164 & Local Formats**: Supports both international and national dialing formats.
- **Pest Powered**: Ships with a comprehensive Pest test suite.

## 📦 Installation

Install the package via composer:

```bash
composer require moetain/myanmar-phone-checker
```

The service provider will automatically register itself.

## ⚙️ Configuration

Publish the config file to customize default behavior and add new country rules:

```bash
php artisan vendor:publish --tag="phone-checker-config"
```

The configuration file allows you to:
- Change the **default country**.
- Add or modify **country rules** (regex, prefixes, lengths).
- Define **operators** with names and logos for any country.

## 🛠 Usage

### Basic Validation

The package provides a convenient `PhoneChecker` facade and is also available via dependency injection.

#### Via Facade
```php
use Moetain\PhoneChecker\Facades\PhoneChecker;

// Check if a number is valid for Myanmar
PhoneChecker::check('09421234567', 'MM'); // true
```

#### Via Dependency Injection
```php
use Moetain\PhoneChecker\PhoneChecker;

public function store(Request $request, PhoneChecker $checker)
{
    if ($checker->check($request->phone, 'MM')) {
        // ...
    }
}
```

### Laravel Validation Rule

The package includes a custom validation rule for seamless integration with Laravel's validation system.

```php
use Moetain\PhoneChecker\Rules\Phone;

$request->validate([
    'phone' => ['required', new Phone('MM')],
]);
```

### Country Detection

Resolve the country of origin from a raw phone string.

```php
// Detects country automatically
$country = PhoneChecker::getCountry('+66 912 345 678'); // 'TH'
$country = PhoneChecker::getCountry('+1-123-456-7890'); // 'US'
```

### Operator Information (Myanmar Specialized)

Identify the carrier and retrieve operator metadata.

```php
// Get operator key (e.g., 'MPT', 'ATOM', 'U9', 'Mytel')
$operator = PhoneChecker::getOperator('09951234567'); // 'U9'

// Get display-friendly operator name
$operatorName = PhoneChecker::getOperatorName('09951234567'); // 'Ooredoo / U9'

// Get operator logo URL
$logo = PhoneChecker::getOperatorLogo('09951234567'); // 'https://.../u9-logo.png'
```

### Country Metadata

Retrieve details about the detected or specified country.

```php
// Get country flag (emoji)
$flag = PhoneChecker::getFlag('MM'); // '🇲🇲'

// Get full country name
$name = PhoneChecker::getName('MM'); // 'Myanmar'

// Get international dialing code
$code = PhoneChecker::getCountryCode('MM'); // '+95'
```

### Comprehensive Information

Get all available information about a phone number in a single call.

```php
$info = PhoneChecker::getInfo('09421234567');

/*
Returns:
[
    'phone'    => '09421234567',
    'country'  => 'Myanmar',
    'iso'      => 'MM',
    'flag'     => '🇲🇲',
    'code'     => '+95',
    'operator' => 'MPT',
    'logo'     => 'https://...',
    'is_valid' => true,
]
*/
```

## 🧪 Testing

The package is tested heavily using Pest. To run the tests, execute:

```bash
composer test
```

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
# myanmar-phone-checker
