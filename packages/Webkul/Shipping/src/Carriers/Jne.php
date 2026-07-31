<?php

namespace Webkul\Shipping\Carriers;

use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;

class Jne extends AbstractShipping
{
    protected $code = 'jne';

    public function calculate()
    {
        if (! $this->isAvailable()) {
            return false;
        }
        return $this->getRates();
    }

    public function getRates(): array
    {
        $services = [
            ['code' => 'reg', 'title' => 'JNE REG (2-3 hari)', 'price' => (int) $this->getConfigData('reg_rate') ?: 15000],
            ['code' => 'yes', 'title' => 'JNE YES (1 hari)',   'price' => (int) $this->getConfigData('yes_rate') ?: 35000],
            ['code' => 'oke', 'title' => 'JNE OKE (3-7 hari)',  'price' => (int) $this->getConfigData('oke_rate') ?: 10000],
        ];

        return array_map(function ($svc) {
            $rate = new CartShippingRate;
            $rate->carrier             = $this->getCode();
            $rate->carrier_title       = $this->getConfigData('title');
            $rate->method              = $this->getCode() . '_' . $svc['code'];
            $rate->method_title        = $svc['title'];
            $rate->method_description  = $svc['title'];
            $rate->price               = core()->convertPrice($svc['price']);
            $rate->base_price          = $svc['price'];
            return $rate;
        }, $services);
    }
}
