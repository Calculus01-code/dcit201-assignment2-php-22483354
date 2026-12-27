<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
