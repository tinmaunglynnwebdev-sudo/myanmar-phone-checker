# Phone Checker for Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)
[![Total Downloads](https://img.shields.io/packagist/dt/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)
[![License](https://img.shields.io/packagist/l/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)
[![Tests](https://img.shields.io/github/actions/workflow/status/tinmaunglynnwebdev-sudo/phone-checker-laravel/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/tinmaunglynnwebdev-sudo/phone-checker-laravel/actions)

A sophisticated, highly configurable phone number validation and identification package for Laravel. Designed for precision, it handles sanitization, validation, and advanced metadata extraction like operator and country detection.

## 🚀 Features

- **Global Validation**: Precision rules for Myanmar (MM), Thailand (TH), Japan (JP), and United States (US).
- **Operator Detection**: Specialized detection for Myanmar carriers (MPT, ATOM, U9/Ooredoo, Mytel).
- **Country Identification**: Automatically resolve the country from any given phone number.
- **Smart Sanitization**: Robustly handles common formatting characters (`-`, ` ` , `( )`) before processing.
- **E.164 & Local Formats**: Supports both international and national dialing formats.
- **Pest Powered**: Ships with a comprehensive Pest test suite.

## 📦 Installation

Install the package via composer:

```bash
composer require reusable/phone-checker
```

The service provider will automatically register itself.

## ⚙️ Configuration

Publish the config file to customize default behavior and add new country rules:

```bash
php artisan vendor:publish --tag="phone-checker-config"
```

## 🛠 Usage

### Basic Validation

The package provides a convenient `PhoneChecker` facade and is also available via dependency injection.

#### Via Facade
```php
use Reusable\PhoneChecker\Facades\PhoneChecker;

// Check if a number is valid for Myanmar
PhoneChecker::check('09421234567', 'MM'); // true
```

#### Via Dependency Injection
```php
use Reusable\PhoneChecker\PhoneChecker;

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
use Reusable\PhoneChecker\Rules\Phone;

$request->validate([
    'phone' => ['required', new Phone('MM')],
]);
```

### Country Detection

Resolve the country of origin from a raw phone string.

```php
// Detects country automatically
$country = PhoneChecker::getCountry('0812345678'); // 'TH'
$country = PhoneChecker::getCountry('+11234567890'); // 'US'
```

### Operator Detection (Myanmar Specialized)

Identify the carrier for Myanmar phone numbers.

```php
// Detect Myanmar mobile operators
$operator = PhoneChecker::getOperator('09951234567'); // 'U9'
$operator = PhoneChecker::getOperator('09771234567'); // 'ATOM'
$operator = PhoneChecker::getOperator('09421234567'); // 'MPT'
$operator = PhoneChecker::getOperator('09611234567'); // 'Mytel'
```

## 🧪 Testing

The package is tested heavily using Pest. To run the tests, execute:

```bash
composer test
```

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
