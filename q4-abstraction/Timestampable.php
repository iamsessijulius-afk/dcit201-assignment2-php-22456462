<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 4: Abstraction (Report Exporters)

// A trait is reusable code that a class copies in with "use"
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
