<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class OyIndonesia extends Payment
{
    protected $code = 'oyindonesia';

    public function getRedirectUrl()
    {
        return route('paymentid.oy.redirect');
    }

    public function getApiKey()
    {
        return $this->getConfigData('api_key');
    }

    public function getUsername()
    {
        return $this->getConfigData('username');
    }

    public function isSandbox(): bool
    {
        return (bool) $this->getConfigData('sandbox');
    }
}
