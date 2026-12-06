<?php

namespace App\Services;

class SberbankService
{
    public function pay($orderNumber, $amount)
    {
        return [
            'success' => true,
            'orderId' => 'fake-' . uniqid(),
            'message' => 'Оплата прошла успешно (имитация)',
        ];
    }
}