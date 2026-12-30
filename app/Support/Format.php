<?php

namespace App\Support;

class Format
{
    public static function eur(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return '€'.number_format($value, 2, ',', '.');
    }

    public static function kg(float|int|string|null $weight): string
    {
        $value = (float) ($weight ?? 0);
        if (fmod($value, 1.0) === 0.0) {
            return number_format($value, 0, ',', '.').' kg';
        }

        return number_format($value, 1, ',', '.').' kg';
    }
}
