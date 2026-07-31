<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class Doku extends Payment
{
    protected $code = 'doku';

    public function getRedirectUrl()
    {
        return route('paymentid.doku.redirect');
    }

    public function getClientId()
    {
        return $this->getConfigData('client_id');
    }

    public function getSharedKey()
    {
        return $this->getConfigData('shared_key');
    }

    public function isSandbox(): bool
    {
        return (bool) $this->getConfigData('sandbox');
    }
}
