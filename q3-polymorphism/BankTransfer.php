<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 3: Polymorphism

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException(
                "Bank name cannot be empty."
            );
        }
    }

    public function getName(): string
    {
        return trim($this->bankName) . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
