<?php

namespace App\Service\Money\ValueObjects\Money;

use App\Service\Money\MoneyCalculator\BcMathCalculator;
use App\Service\Money\ValueObjects\Currency;
use InvalidArgumentException;

final class Money implements MoneyInterface
{
    private string $amount;
    private Currency $currency;
    private static string $calculator = BcMathCalculator::class;

    public function __construct(
        string $amount,
        Currency $currency,
    ) {
        if (!is_numeric($amount)) {
            throw new InvalidArgumentException('Amount must be numeric');
        }

        $this->amount = $amount;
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
        $sum = self::$calculator::add($this->getAmount(), $added->getAmount());

        return new self($sum, $this->getCurrency());
    }

    public function multiply(int|string $multiplier): MoneyInterface
    {
        $multiplied = self::$calculator::multiply($this->getAmount(), strval($multiplier));

        return new self($multiplied, $this->getCurrency());
    }

    public function subtract(int|string $subtrahend): MoneyInterface
    {
        $subtracted = self::$calculator::subtract($this->getAmount(), strval($subtrahend));

        return new self($subtracted, $this->getCurrency());
    }

    public function divide(int|string $divisor): MoneyInterface
    {
        $divided = self::$calculator::divide($this->getAmount(), strval($divisor));

        return new self($divided, $this->getCurrency());
    }

    public function isNegative(): bool
    {
        return self::$calculator::compare('0', $this->getAmount());
    }

    public function addPercent(string $percent): MoneyInterface
    {
        $withPercent = self::$calculator::addPercent($this->getAmount(), $percent);

        return new self($withPercent, $this->getCurrency());
    }
}
