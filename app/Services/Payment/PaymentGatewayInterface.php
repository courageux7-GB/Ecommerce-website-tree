<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    public function code(): string;

    public function label(): string;

    public function initialize(Order $order): Payment;
}
