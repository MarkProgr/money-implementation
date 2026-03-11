<?php

namespace App\Service\Money\MoneyCalculator;

interface MoneyCalculator
{
    public static function add(string $amount, string $addedAmount): string;

    public static function divide(string $amount, string $divisor): string;

    public static function multiply(string $amount, string $multiplier): string;

    public static function subtract(string $amount, string $subtrahend): string;

    public static function compare(string $firstAmount, string $secondAmount): int;

    public static function addPercent(string $amount, string $percent): string;
}
