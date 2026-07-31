<?php

namespace Webkul\PaymentId\Payment;

use Webkul\Payment\Payment\Payment;

class QrisManual extends Payment
{
    protected $code = 'qris_manual';

    public function getRedirectUrl()
    {
        return null;
    }

    public function getQrisImage()
    {
        return $this->getConfigData('qris_image');
    }

    public function getNmid()
    {
        return $this->getConfigData('nmid');
    }
}
