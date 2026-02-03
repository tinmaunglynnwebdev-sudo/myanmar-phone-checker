# Phone Checker for Laravel (မြန်မာဘာသာ)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)
[![Total Downloads](https://img.shields.io/packagist/dt/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)
[![License](https://img.shields.io/packagist/l/reusable/phone-checker.svg?style=flat-square)](https://packagist.org/packages/reusable/phone-checker)

Laravel အတွက် ဖုန်းနံပါတ် စစ်ဆေးခြင်း (Validation) နှင့် Metadata များ (Operator, Country) ခွဲခြားခြင်းများကို လွယ်ကူစွာ ပြုလုပ်နိုင်သည့် Package ဖြစ်ပါသည်။ ၎င်းကို စနစ်တကျ တည်ဆောက်ထားပြီး လိုအပ်သလို စိတ်ကြိုက် ပြင်ဆင် အသုံးပြုနိုင်ပါသည်။

## 🚀 ထူးခြားချက်များ (Features)

- **Global Validation**: မြန်မာ (MM)၊ ထိုင်း (TH)၊ ဂျပန် (JP) နှင့် အမေရိကန် (US) ဖုန်းနံပါတ်များကို တိကျစွာ စစ်ဆေးပေးနိုင်သည်။
- **Operator Detection**: မြန်မာနိုင်ငံရှိ အော်ပရေတာများဖြစ်သော (MPT, ATOM, U9/Ooredoo, Mytel) များကို ခွဲခြားပေးနိုင်သည်။
- **Country Identification**: ဖုန်းနံပါတ်မှတစ်ဆင့် မည်သည့်နိုင်ငံဖြစ်သည်ကို အလိုအလျောက် ရှာဖွေပေးနိုင်သည်။
- **Smart Sanitization**: ဖုန်းနံပါတ်များရှိ နေရာလွတ်များနှင့် သင်္ကေတများ (`-`, ` ` , `( )`) ကို အလိုအလျောက် ဖယ်ရှားပြီးမှ စစ်ဆေးပေးသည်။
- **E.164 & Local Formats**: နိုင်ငံတကာသုံး (+95) နှင့် ပြည်တွင်းသုံး (09) Format နှစ်မျိုးလုံးကို Support လုပ်ပေးသည်။
- **Pest Powered**: စနစ်တကျ စမ်းသပ်ထားသော Pest test suite များ ပါဝင်သည်။

## 📦 တပ်ဆင်ခြင်း (Installation)

Package ကို composer အသုံးပြု၍ တပ်ဆင်နိုင်ပါသည်:

```bash
composer require reusable/phone-checker
```

Service provider ကို အလိုအလျောက် register ပြုလုပ်ပေးသွားမည် ဖြစ်ပါသည်။

## ⚙️ ပြင်ဆင်သတ်မှတ်ခြင်း (Configuration)

Default configuration များကို ပြင်ဆင်လိုပါက သို့မဟုတ် Country rules အသစ်များ ထည့်လိုပါက အောက်ပါ command ဖြင့် config file ထုတ်ယူနိုင်ပါသည်:

```bash
php artisan vendor:publish --tag="phone-checker-config"
```

## 🛠 အသုံးပြုပုံ (Usage)

### ဖုန်းနံပါတ် စစ်ဆေးခြင်း (Basic Validation)

`PhoneChecker` facade ကို အသုံးပြု၍ သော်လည်းကောင်း၊ Dependency Injection အသုံးပြု၍ သော်လည်းကောင်း ဖုန်းနံပါတ်များကို စစ်ဆေးနိုင်ပါသည်။

#### Facade အသုံးပြုပုံ
```php
use Reusable\PhoneChecker\Facades\PhoneChecker;

// မြန်မာဖုန်းနံပါတ် ဟုတ်မဟုတ် စစ်ဆေးခြင်း
PhoneChecker::check('09421234567', 'MM'); // true
```

#### Dependency Injection အသုံးပြုပုံ
```php
use Reusable\PhoneChecker\PhoneChecker;

public function store(Request $request, PhoneChecker $checker)
{
    if ($checker->check($request->phone, 'MM')) {
        // ...
    }
}
```

### Laravel Validation Rule အသုံးပြုပုံ

Laravel ၏ validation system တွင် custom rule အဖြစ် တိုက်ရိုက် အသုံးပြုနိုင်ပါသည်။

```php
use Reusable\PhoneChecker\Rules\Phone;

$request->validate([
    'phone' => ['required', new Phone('MM')],
]);
```

### နိုင်ငံ ခွဲခြားခြင်း (Country Detection)

ဖုန်းနံပါတ်တစ်ခုကို ကြည့်ပြီး ၎င်းသည် မည်သည့်နိုင်ငံမှ ဖြစ်သည်ကို ခွဲခြားနိုင်ပါသည်။

```php
// နိုင်ငံကို အလိုအလျောက် ရှာဖွေခြင်း
$country = PhoneChecker::getCountry('0812345678'); // 'TH'
$country = PhoneChecker::getCountry('+11234567890'); // 'US'
```

### အော်ပရေတာ ခွဲခြားခြင်း (Operator Detection - မြန်မာသီးသန့်)

မြန်မာဖုန်းနံပါတ်များအတွက် မည်သည့် SIM Card အသုံးပြုထားသည်ကို ခွဲခြားနိုင်ပါသည်။

```php
// မြန်မာ အော်ပရေတာ ခွဲခြားခြင်း
$operator = PhoneChecker::getOperator('09951234567'); // 'U9'
$operator = PhoneChecker::getOperator('09771234567'); // 'ATOM'
$operator = PhoneChecker::getOperator('09421234567'); // 'MPT'
$operator = PhoneChecker::getOperator('09611234567'); // 'Mytel'
```

## 🧪 စမ်းသပ်ခြင်း (Testing)

Package ကို Pest အသုံးပြု၍ စမ်းသပ်နိုင်ပါသည်:

```bash
composer test
```

## 📄 License

The MIT License (MIT). အသေးစိတ်ကို [License File](LICENSE.md) တွင် ကြည့်ရှုနိုင်ပါသည်။
