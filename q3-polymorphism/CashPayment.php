<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 3: Polymorphism

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.00;
    }
}
