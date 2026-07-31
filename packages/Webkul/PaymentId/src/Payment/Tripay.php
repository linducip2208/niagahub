<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class Tripay extends Payment
{
    protected $code = 'tripay';

    public function getRedirectUrl()
    {
        return route('paymentid.tripay.redirect');
    }

    public function getApiKey()
    {
        return $this->getConfigData('api_key');
    }

    public function getPrivateKey()
    {
        return $this->getConfigData('private_key');
    }

    public function getMerchantCode()
    {
        return $this->getConfigData('merchant_code');
    }

    public function isSandbox(): bool
    {
        return (bool) $this->getConfigData('sandbox');
    }
}
