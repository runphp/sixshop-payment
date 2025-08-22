<?php
declare(strict_types=1);
namespace SixShop\Payment\Controller;

use SixShop\Core\Helper;
use SixShop\Payment\PaymentManager;
use think\Response;
use think\response\Json;

class PaymentController
{
    public function index(PaymentManager $paymentManager): Response
    {
        return Helper::success_response($paymentManager->getAllPayment());
    }
}