<?php
declare(strict_types=1);
namespace SixShop\Payment\Event;

use SixShop\Core\Request;

class GatheringPaymentEvent
{
    public function __construct(public Request $request)
    {
    }
}