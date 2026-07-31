<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class IPaymu extends Payment
{
    protected $code = 'ipaymu';

    public function getRedirectUrl()
    {
        return route('paymentid.ipaymu.redirect');
    }

    public function getApiKey()
    {
        return $this->getConfigData('api_key');
    }

    public function getVa()
    {
        return $this->getConfigData('va');
    }

    public function isSandbox(): bool
    {
        return (bool) $this->getConfigData('sandbox');
    }
}
