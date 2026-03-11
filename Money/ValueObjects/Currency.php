<?php

namespace App\Service\Money\ValueObjects;

class Currency
{
    private string $code;

    public function __construct(string $code = 'BYN')
    {
        $this->code = $code;
    }

    public function getCode(): string
    {
        return $this->code;
    }
}
