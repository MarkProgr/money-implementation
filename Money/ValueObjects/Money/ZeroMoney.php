<?php

namespace App\Service\Money\ValueObjects\Money;

use App\Service\Money\MoneyCalculator\BcMathCalculator;
use App\Service\Money\ValueObjects\Currency;

final class ZeroMoney implements MoneyInterface
{
    private string $amount;

    private Currency $currency;

    private static BcMathCalculator $calculator;

    public function __construct(
        Currency $currency,
    ) {
        $this->amount = '0.00';
        $this->currency = $currency;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function add(MoneyInterface $added): MoneyInterface
    {
        $sum = self::$calculator->add($this->getAmount(), $added->getAmount());

        if ($sum === $this->getAmount()) {
            return $this;
        }

        return new Money($sum, $this->getCurrency());
    }

    public function multiply(int|string $multiplier): MoneyInterface
    {
        return $this;
    }

    public function subtract(int|string $subtrahend): MoneyInterface
    {
        $subtracted = self::$calculator->subtract($this->getAmount(), $subtrahend);

        if ($subtracted === $this->getAmount()) {
            return $this;
        }

        return new Money($subtracted, $this->getCurrency());
    }

    public function divide(int|string $divisor): MoneyInterface
    {
        return $this;
    }

    public function isNegative(): bool
    {
        return self::$calculator->compare('0', $this->getAmount());
    }

    public function addPercent(string $percent): MoneyInterface
    {
        return $this;
    }
}
