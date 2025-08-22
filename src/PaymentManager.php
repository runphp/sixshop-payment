<?php
declare(strict_types=1);
namespace SixShop\Payment;

use SixShop\Payment\Contracts\PaymentResponse;
use SixShop\Payment\Entity\ExtensionPaymentEntity;
use SixShop\Payment\Enum\PaymentBizEnum;
use SixShop\Payment\Event\GatheringPaymentEvent;
use SixShop\System\ExtensionManager;
use SixShop\System\Model\ExtensionModel;
use think\facade\Event;
use think\Request;

readonly class PaymentManager
{

    public function __construct(
        private ExtensionManager $extensionManager,
        private ExtensionPaymentEntity $extensionPaymentEntity,
    )
    {
    }

    /**
     * 获取所有支付方式
     *
     * @return PaymentInfo[]
     */
    public function getAllPayment():array
    {
        /* @var PaymentInfo[] $paymentList */
        $paymentList = Event::trigger(GatheringPaymentEvent::class);
        $paymentIds = array_column($paymentList, 'id');
        $statusMap = ExtensionModel::whereIn('id', $paymentIds)->column(['status','id'], 'id', true);
        $payTypeList = extension_config('payment', 'pay_type')??[];
        foreach ($paymentList as $payment) {
            $payment->status = $statusMap[$payment->id]['status'];
            $payment->enabled = in_array($payment->id, $payTypeList, true);
        }
        return $paymentList;
    }

    /**
     *  创建支付订单
     */
    public function create($paymentId,  array $order, PaymentBizEnum $bizType = PaymentBizEnum::ORDER_PAY):  PaymentResponse
    {
        $extension = $this->extensionManager->getExtension($paymentId);
        return $extension->getPaymentProvider()->create($order, $bizType);
    }

    /**
     * 获取指定支付方式
     */
    public function getPayment($paymentId):array
    {
        return [
            // todo
        ];
    }

    /**
     * 开启支付方式
     */
    public function enablePayment($paymentId):bool
    {
        // todo
        return true;
    }

    /**
     * 关闭支付方式
     */
    public function disablePayment($paymentId):bool
    {
        // todo
        return true;
    }
}