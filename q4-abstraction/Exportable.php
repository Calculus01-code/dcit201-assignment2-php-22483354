<?php
declare(strict_types=1);

// Name: Ofei Alexander Kwasi
// Student ID: 22483354
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
