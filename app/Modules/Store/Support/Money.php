<?php

namespace App\Modules\Store\Support;

/** Money helpers. Amounts are whole paisa (integers). */
class Money
{
    public static function format(int $paisa): string
    {
        $taka = intdiv($paisa, 100);
        $rest = $paisa % 100;

        return '৳'.number_format($taka).($rest ? sprintf('.%02d', $rest) : '');
    }

    /** Taka typed in the admin (e.g. "499" or "499.50") to paisa. */
    public static function toPaisa(mixed $taka): int
    {
        if ($taka === null || $taka === '') {
            return 0;
        }

        return (int) round(((float) $taka) * 100);
    }
}
