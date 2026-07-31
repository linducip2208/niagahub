<?php

namespace Webkul\Shipping\Carriers;

use Webkul\Checkout\Models\CartShippingRate;

class SiCepat extends AbstractShipping
{
    protected $code = 'sicepat';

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
            ['code' => 'reg', 'title' => 'SiCepat REG (1-2 hari)', 'price' => (int) $this->getConfigData('reg_rate') ?: 16000],
            ['code' => 'best','title' => 'SiCepat BEST (1 hari)',   'price' => (int) $this->getConfigData('best_rate') ?: 38000],
        ];

        return array_map(function ($svc) {
            $rate = new CartShippingRate;
            $rate->carrier       = $this->getCode();
            $rate->carrier_title = $this->getConfigData('title');
            $rate->method        = $this->getCode() . '_' . $svc['code'];
            $rate->method_title  = $svc['title'];
            $rate->price         = core()->convertPrice($svc['price']);
            $rate->base_price    = $svc['price'];
            return $rate;
        }, $services);
    }
}
