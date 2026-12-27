<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 3: Polymorphism

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        if (!preg_match('/^[0-9]{16}$/', $this->cardNumber)) {
            throw new InvalidArgumentException(
                "Card number must contain exactly 16 digits."
            );
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
