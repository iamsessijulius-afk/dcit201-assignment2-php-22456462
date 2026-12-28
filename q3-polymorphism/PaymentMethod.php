<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 3: Polymorphism (Checkout Payment Methods)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
