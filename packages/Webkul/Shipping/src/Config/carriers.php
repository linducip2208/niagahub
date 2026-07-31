<?php

return [
    'flatrate' => [
        'code' => 'flatrate',
        'title' => 'Flat Rate',
        'description' => 'Flat Rate Shipping',
        'active' => true,
        'default_rate' => '10',
        'type' => 'per_unit',
        'class' => 'Webkul\Shipping\Carriers\FlatRate',
    ],

    'free' => [
        'code' => 'free',
        'title' => 'Free Shipping',
        'description' => 'Free Shipping',
        'active' => true,
        'default_rate' => '0',
        'class' => 'Webkul\Shipping\Carriers\Free',
    ],

    'jne' => [
        'code'        => 'jne',
        'title'       => 'JNE',
        'description' => 'JNE (Jalur Nugraha Ekakurir)',
        'active'      => true,
        'reg_rate'    => '15000',
        'yes_rate'    => '35000',
        'oke_rate'    => '10000',
        'class'       => 'Webkul\Shipping\Carriers\Jne',
    ],

    'jnt' => [
        'code'        => 'jnt',
        'title'       => 'J&T Express',
        'description' => 'J&T Express',
        'active'      => true,
        'reg_rate'    => '15000',
        'eco_rate'    => '9000',
        'class'       => 'Webkul\Shipping\Carriers\Jnt',
    ],

    'sicepat' => [
        'code'        => 'sicepat',
        'title'       => 'SiCepat',
        'description' => 'SiCepat Express',
        'active'      => true,
        'reg_rate'    => '16000',
        'best_rate'   => '38000',
        'class'       => 'Webkul\Shipping\Carriers\SiCepat',
    ],

    'anteraja' => [
        'code'        => 'anteraja',
        'title'       => 'AnterAja',
        'description' => 'AnterAja',
        'active'      => true,
        'reg_rate'    => '14000',
        'nd_rate'     => '30000',
        'class'       => 'Webkul\Shipping\Carriers\AnterAja',
    ],

    'biteship' => [
        'code'           => 'biteship',
        'title'          => 'Biteship',
        'description'    => 'Multi-courier via Biteship API (JNE, J&T, SiCepat, AnterAja, GoSend, GrabExpress)',
        'active'         => false,
        'api_key'        => '',
        'origin_area_id' => '',
        'couriers'       => 'jne,sicepat,jnt,anteraja',
        'fallback_rate'  => '15000',
        'class'          => 'Webkul\Shipping\Carriers\Biteship',
    ],

    'kiriminaja' => [
        'code'           => 'kiriminaja',
        'title'          => 'KiriminAja',
        'description'    => 'Multi-courier via KiriminAja API (JNE, J&T, SiCepat, AnterAja, POS)',
        'active'         => false,
        'api_key'        => '',
        'origin_address' => '',
        'couriers'       => 'jne,jnt,sicepat',
        'fallback_rate'  => '13000',
        'class'          => 'Webkul\Shipping\Carriers\KiriminAja',
    ],
];
