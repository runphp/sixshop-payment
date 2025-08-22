<?php
declare(strict_types=1);


use SixShop\Payment\Controller\PaymentController;
use think\facade\Route;

Route::resource('', PaymentController::class)->middleware([
    'auth'
]);
