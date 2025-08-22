<?php
declare(strict_types=1);

namespace SixShop\Payment\Enum;


enum NumberBizEnum: int
{
    // 1 订单号 2 订单支付
    case ORDER_NO = 1;
    case ORDER_PAY = 2;

    public function toString(): string
    {
        return match ($this) {
            self::ORDER_NO => '订单号',
            self::ORDER_PAY => '订单支付',
        };
    }

    public static function fromPaymentBiz(PaymentBizEnum $biz): self
    {
        return match ($biz) {
            PaymentBizEnum::ORDER_PAY => self::ORDER_PAY,
        };
    }
}