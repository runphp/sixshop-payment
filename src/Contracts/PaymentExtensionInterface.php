<?php

namespace SixShop\Payment\Contracts;

interface PaymentExtensionInterface
{
    /**
     * 获取支付方式提供者
     */
    public function getPaymentProvider(): PaymentProviderInterface;
}