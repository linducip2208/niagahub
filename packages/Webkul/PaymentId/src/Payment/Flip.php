<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class Flip extends Payment
{
    protected $code = 'flip';

    public function getRedirectUrl()
    {
        return route('paymentid.flip.redirect');
    }

    public function getApiKey()
    {
        return $this->getConfigData('api_key');
    }

    public function isSandbox(): bool
    {
        return (bool) $this->getConfigData('sandbox');
    }
}
