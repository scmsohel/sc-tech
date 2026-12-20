<?php

namespace App\Modules\Store\Contracts;

use App\Modules\Store\Models\Order;

/**
 * How a customer pays for an order. Today: ManualPaymentProvider (send money + TrxID, admin checks).
 * Later (Phase 6+): an implementation that uses the SC Tech payment gateway.
 */
interface PaymentProvider
{
    /** Payment methods the customer can choose: key => label. */
    public function methods(): array;

    /** Lines telling the customer how to pay this order with the chosen method. */
    public function instructions(Order $order): array;
}
