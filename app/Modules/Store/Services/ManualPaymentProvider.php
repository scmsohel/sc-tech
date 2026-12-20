<?php

namespace App\Modules\Store\Services;

use App\Modules\Settings\Models\Setting;
use App\Modules\Store\Contracts\PaymentProvider;
use App\Modules\Store\Models\Order;
use App\Modules\Store\Support\Money;

/**
 * Customer sends money to one of the owner's numbers and gives the transaction id.
 * The admin checks it in the admin panel and marks the order paid.
 * A method is offered only when its number is filled in Admin > Settings.
 */
class ManualPaymentProvider implements PaymentProvider
{
    private const METHODS = [
        'bkash' => ['bKash', 'store_bkash_number'],
        'nagad' => ['Nagad', 'store_nagad_number'],
        'rocket' => ['Rocket', 'store_rocket_number'],
    ];

    public function methods(): array
    {
        $methods = [];

        foreach (self::METHODS as $key => [$label, $setting]) {
            if (filled(Setting::value($setting))) {
                $methods[$key] = $label;
            }
        }

        return $methods;
    }

    public function number(string $method): ?string
    {
        return isset(self::METHODS[$method]) ? Setting::value(self::METHODS[$method][1]) : null;
    }

    public function instructions(Order $order): array
    {
        $label = $this->methods()[$order->payment_method] ?? null;
        $number = $this->number((string) $order->payment_method);

        if (! $label || ! $number) {
            return [];
        }

        return array_values(array_filter([
            __('Open :method and choose "Send Money".', ['method' => $label]),
            __('Send :amount to :number.', ['amount' => Money::format($order->total), 'number' => $number]),
            __('Use this reference if asked: :ref', ['ref' => $order->number]),
            __('Then enter the sender number and the Transaction ID (TrxID) below.'),
            Setting::value('store_payment_note'),
        ]));
    }
}
