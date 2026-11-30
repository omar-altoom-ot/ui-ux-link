<?php

namespace App\Support;

class Money
{
    public static function cents(mixed $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    public static function format(mixed $amount, ?string $currency = null): string
    {
        $formatted = number_format((float) $amount, 2);

        return $currency ? $formatted.' '.$currency : $formatted;
    }
}
