<?php

namespace Webkul\Shipping\Carriers;

use Webkul\Checkout\Models\CartShippingRate;

class Jnt extends AbstractShipping
{
    protected $code = 'jnt';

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
            ['code' => 'reg', 'title' => 'J&T Regular (2-3 hari)', 'price' => (int) $this->getConfigData('reg_rate') ?: 15000],
            ['code' => 'eco', 'title' => 'J&T ECO (3-5 hari)',     'price' => (int) $this->getConfigData('eco_rate') ?: 9000],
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
