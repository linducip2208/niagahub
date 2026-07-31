<?php

namespace Webkul\Shipping\Carriers;

use Webkul\Checkout\Models\CartShippingRate;

class AnterAja extends AbstractShipping
{
    protected $code = 'anteraja';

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
            ['code' => 'reg', 'title' => 'AnterAja Regular (2-3 hari)', 'price' => (int) $this->getConfigData('reg_rate') ?: 14000],
            ['code' => 'nd',  'title' => 'AnterAja Next Day (1 hari)',   'price' => (int) $this->getConfigData('nd_rate') ?: 30000],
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
