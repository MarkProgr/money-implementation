<?php

namespace App\Service\Money\MoneyCalculator;

use InvalidArgumentException;

final readonly class BcMathCalculator implements MoneyCalculator
{
    private const int SCALE = 2;

    public static function add(string $amount, string $addedAmount): string
    {
        return bcadd($amount, $addedAmount, self::SCALE);
    }

    public static function divide(string $amount, string $divisor): string
    {
        if (bccomp($divisor, '0') === 0) {
            throw new InvalidArgumentException('Divisor cannot be zero');
        }

        return bcdiv($amount, $divisor);
    }

    public static function multiply(string $amount, string $multiplier): string
    {
        return bcmul($amount, $multiplier, self::SCALE);
    }

    public static function subtract(string $amount, string $subtrahend): string
    {
        return bcsub($amount, $subtrahend, self::SCALE);
    }

    public static function compare(string $firstAmount, string $secondAmount): int
    {
        return bccomp($firstAmount, $secondAmount, self::SCALE);
    }

    public static function addPercent(string $amount, string $percent): string
    {
        $totalPercent = bcadd($percent, '1', self::SCALE);

        return bcmul($amount, $totalPercent, self::SCALE);
    }
}
