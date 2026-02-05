# Phone Checker for Laravel (မြန်မာဘာသာ)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)
[![Total Downloads](https://img.shields.io/packagist/dt/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)
[![License](https://img.shields.io/packagist/l/moetain/myanmar-phone-checker.svg?style=flat-square)](https://packagist.org/packages/moetain/myanmar-phone-checker)

Laravel အတွက် ဖုန်းနံပါတ် စစ်ဆေးခြင်း (Validation) နှင့် Metadata များ (Operator, Country) ခွဲခြားခြင်းများကို လွယ်ကူစွာ ပြုလုပ်နိုင်သည့် Package ဖြစ်ပါသည်။ ၎င်းကို စနစ်တကျ တည်ဆောက်ထားပြီး လိုအပ်သလို စိတ်ကြိုက် ပြင်ဆင် အသုံးပြုနိုင်ပါသည်။

## 🚀 ထူးခြားချက်များ (Features)

- **Global Validation**: မြန်မာ (MM)၊ ထိုင်း (TH)၊ ဂျပန် (JP)၊ အမေရိကန် (US)၊ တရုတ် (CN)၊ ဗီယက်နမ် (VN) နှင့် ယူနိုက်တက်ကင်းဒမ်း (GB) ဖုန်းနံပါတ်များကို တိကျစွာ စစ်ဆေးပေးနိုင်သည်။
- **Operator Detection**: မြန်မာနိုင်ငံရှိ အော်ပရေတာများဖြစ်သော (MPT, ATOM, U9/Ooredoo, Mytel) များကို ခွဲခြားပေးနိုင်သည်။
- **Country Identification**: ဖုန်းနံပါတ်မှတစ်ဆင့် မည်သည့်နိုင်ငံဖြစ်သည်ကို အလိုအလျောက် ရှာဖွေပေးနိုင်သည်။
- **Smart Sanitization**: ဖုန်းနံပါတ်များရှိ နေရာလွတ်များနှင့် သင်္ကေတများ (`-`, ` ` , `( )`) ကို အလိုအလျောက် ဖယ်ရှားပြီးမှ စစ်ဆေးပေးသည်။
- **E.164 & Local Formats**: နိုင်ငံတကာသုံး (+95) နှင့် ပြည်တွင်းသုံး (09) Format နှစ်မျိုးလုံးကို Support လုပ်ပေးသည်။
- **Pest Powered**: စနစ်တကျ စမ်းသပ်ထားသော Pest test suite များ ပါဝင်သည်။

## 📦 တပ်ဆင်ခြင်း (Installation)

Package ကို composer အသုံးပြု၍ တပ်ဆင်နိုင်ပါသည်:

```bash
composer require moetain/myanmar-phone-checker
```

Service provider ကို အလိုအလျောက် register ပြုလုပ်ပေးသွားမည် ဖြစ်ပါသည်။

## ⚙️ ပြင်ဆင်သတ်မှတ်ခြင်း (Configuration)

Default configuration များကို ပြင်ဆင်လိုပါက သို့မဟုတ် Country rules အသစ်များ ထည့်လိုပါက အောက်ပါ command ဖြင့် config file ထုတ်ယူနိုင်ပါသည်:

```bash
php artisan vendor:publish --tag="phone-checker-config"
```

Config file တွင် အောက်ပါတို့ကို ပြင်ဆင်နိုင်ပါသည်:
- **Default country** ပြောင်းလဲခြင်း။
- **Country rules** အသစ်များ ထည့်သွင်းခြင်း သို့မဟုတ် ပြင်ဆင်ခြင်း (regex, prefixes, lengths)။
- နိုင်ငံအလိုက် **အော်ပရေတာများ**၊ အမည်များနှင့် Logo များကို သတ်မှတ်ခြင်း။

## 🛠 အသုံးပြုပုံ (Usage)

### ဖုန်းနံပါတ် စစ်ဆေးခြင်း (Basic Validation)

`PhoneChecker` facade ကို အသုံးပြု၍ သော်လည်းကောင်း၊ Dependency Injection အသုံးပြု၍ သော်လည်းကောင်း ဖုန်းနံပါတ်များကို စစ်ဆေးနိုင်ပါသည်။

#### Facade အသုံးပြုပုံ
```php
use Moetain\PhoneChecker\Facades\PhoneChecker;

// မြန်မာဖုန်းနံပါတ် ဟုတ်မဟုတ် စစ်ဆေးခြင်း
PhoneChecker::check('09421234567', 'MM'); // true
```

#### Dependency Injection အသုံးပြုပုံ
```php
use Moetain\PhoneChecker\PhoneChecker;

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
use Moetain\PhoneChecker\Rules\Phone;

$request->validate([
    'phone' => ['required', new Phone('MM')],
]);
```

### နိုင်ငံ ခွဲခြားခြင်း (Country Detection)

ဖုန်းနံပါတ်တစ်ခုကို ကြည့်ပြီး ၎င်းသည် မည်သည့်နိုင်ငံမှ ဖြစ်သည်ကို ခွဲခြားနိုင်ပါသည်။

```php
// နိုင်ငံကို အလိုအလျောက် ရှာဖွေခြင်း
$country = PhoneChecker::getCountry('+66 912 345 678'); // 'TH'
$country = PhoneChecker::getCountry('+1-123-456-7890'); // 'US'
```

### အော်ပရေတာ အချက်အလက်များ (Operator Information - မြန်မာသီးသန့်)

မြန်မာဖုန်းနံပါတ်များအတွက် အော်ပရေတာ အမည်နှင့် Logo အချက်အလက်များကို ရယူနိုင်ပါသည်။

```php
// အော်ပရေတာ Key ကို ရယူခြင်း (e.g., 'MPT', 'ATOM', 'U9', 'Mytel')
$operator = PhoneChecker::getOperator('09951234567'); // 'U9'

// အော်ပရေတာ အမည်အပြည့်အစုံကို ရယူခြင်း
$operatorName = PhoneChecker::getOperatorName('09951234567'); // 'Ooredoo / U9'

// အော်ပရေတာ Logo URL ကို ရယူခြင်း
$logo = PhoneChecker::getOperatorLogo('09951234567'); // 'https://...'
```

### နိုင်ငံဆိုင်ရာ အချက်အလက်များ (Country Metadata)

နိုင်ငံအလိုက် Flag၊ အမည်နှင့် ဖုန်းကုဒ်များကို ရယူနိုင်ပါသည်။

```php
// နိုင်ငံတော်အလံ (Emoji) ကို ရယူခြင်း
$flag = PhoneChecker::getFlag('MM'); // '🇲🇲'

// နိုင်ငံအမည်ကို ရယူခြင်း
$name = PhoneChecker::getName('MM'); // 'Myanmar'

// နိုင်ငံတကာ ဖုန်းကုဒ်ကို ရယူခြင်း
$code = PhoneChecker::getCountryCode('MM'); // '+95'
```

### အချက်အလက်အားလုံးကို တစ်ပြိုင်နက် ရယူခြင်း (Comprehensive Information)

ဖုန်းနံပါတ်တစ်ခု၏ အချက်အလက်အားလုံးကို array တစ်ခုတည်းဖြင့် ရယူနိုင်ပါသည်။

```php
$info = PhoneChecker::getInfo('09421234567');

/*
ရလဒ်:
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

## 🧪 စမ်းသပ်ခြင်း (Testing)

Package ကို Pest အသုံးပြု၍ စမ်းသပ်နိုင်ပါသည်:

```bash
composer test
```

## 📄 License

The MIT License (MIT). အသေးစိတ်ကို [License File](LICENSE.md) တွင် ကြည့်ရှုနိုင်ပါသည်။
