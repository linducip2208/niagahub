<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class Xendit extends Payment
{
    protected $code = 'xendit';

    public function getRedirectUrl()
    {
        return route('paymentid.xendit.redirect');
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
