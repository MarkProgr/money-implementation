<?php

namespace App\Service\Money\ValueObjects\Money;

use App\Service\Money\ValueObjects\Currency;

/**
 * @property string $amount
 * @property Currency $currency
 */
interface MoneyInterface
{
    public function getAmount(): string;

    public function getCurrency(): Currency;

    public function add(MoneyInterface $added): MoneyInterface;

    public function multiply(int|string $multiplier): MoneyInterface;

    public function subtract(int|string $subtrahend): MoneyInterface;

    public function divide(int|string $divisor): MoneyInterface;

    public function isNegative(): bool;

    public function addPercent(string $percent): MoneyInterface;
}
