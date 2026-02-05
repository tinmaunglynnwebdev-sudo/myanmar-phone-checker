<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Country (ISO 3166-1 alpha-2)
    |--------------------------------------------------------------------------
    */
    'default_country' => 'MM',

    /*
    |--------------------------------------------------------------------------
    | Country Phone Rules
    |--------------------------------------------------------------------------
    |
    | country_code     : E.164 country code (no +)
    | national_prefix  : local leading prefix
    | regex            : validation after sanitize
    |
    */
    'countries' => [

        'CN' => [ // like +86-139-1234-5678
            'name'            => 'China',
            'flag'            => '🇨🇳',
            'country_code'    => '86',
            'national_prefix' => '0',
            'min_length'      => 11,
            'max_length'      => 11,
            'regex'           => '/^(0|\+86)?1\d{10}$/',
        ],

        'US' => [ // like +1-123-456-7890
            'name'            => 'USA',
            'flag'            => '🇺🇸',
            'country_code'    => '1',
            'national_prefix' => null,
            'min_length'      => 10,
            'max_length'      => 11,
            'regex'           => '/^(\+1)?\d{10}$/',
        ],

        'JP' => [ // like +81-90-1234-5678
            'name'            => 'Japan',
            'flag'            => '🇯🇵',
            'country_code'    => '81',
            'national_prefix' => '0',
            'min_length'      => 10,
            'max_length'      => 10,
            'regex'           => '/^(0|\+81)?[789]0\d{8}$/', // Mobile focus
        ],

        'VN' => [ // like +84 912 345 678
            'name'            => 'Vietnam',
            'flag'            => '🇻🇳',
            'country_code'    => '84',
            'national_prefix' => '0',
            'min_length'      => 9,
            'max_length'      => 9,
            'regex'           => '/^(0|\+84)?[35789]\d{8}$/',
        ],

        'GB' => [ // like +44 7700 900000
            'name'            => 'United Kingdom',
            'flag'            => '🇬🇧',
            'country_code'    => '44',
            'national_prefix' => '0',
            'min_length'      => 10,
            'max_length'      => 10,
            'regex'           => '/^(0|\+44)?7\d{9}$/',
        ],

        'MM' => [ // like +95 912 345 678
            'name'            => 'Myanmar',
            'flag'            => '🇲🇲',
            'country_code'    => '95',
            'national_prefix' => '09',
            'min_length'      => 9,
            'max_length'      => 12,
            'regex'           => '/^(09|\+959)[2456789]\d{6,8}$/',
            'operators'       => [
                'MPT'   => [
                    'name'  => 'MPT',
                    'regex' => '/^(09|\+959)(2[0-9]|4[245]|5[0-9]|8[0-9]|91|73)\d{5,9}$/',
                    'logo'  => 'https://upload.wikimedia.org/wikipedia/en/3/3c/Myanma_Posts_and_Telecommunications_logo.png',
                ],
                'ATOM'  => [
                    'name'  => 'ATOM',
                    'regex' => '/^(09|\+959)(7[4-9]|6[5-9])\d{5,9}$/',
                    'logo'  => 'https://www.atom.com.mm/themes/custom/atom/logo.svg',
                ],
                'U9'    => [
                    'name'  => 'U9',
                    'regex' => '/^(09|\+959)(9[4-9]|40)\d{5,9}$/',
                    'logo'  => 'https://upload.wikimedia.org/wikipedia/commons/4/4b/Ooredoo_logo.svg',
                ],
                'Mytel' => [
                    'name'  => 'Mytel',
                    'regex' => '/^(09|\+959)(6[1-3]|96[0-9])\d{5,9}$/',
                    'logo'  => 'https://www.mytel.com.mm/images/logo.png',
                ],
            ],
        ],

        'TH' => [ // like +66 912 345 678
            'name'            => 'Thailand',
            'flag'            => '🇹🇭',
            'country_code'    => '66',
            'national_prefix' => '0',
            'min_length'      => 9,
            'max_length'      => 11,
            'regex'           => '/^(0|\+66)\d{8,9}$/',
        ],

    ],
];
