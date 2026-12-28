<?php
// Name: Daniel Gyasi | Student ID: 22442417 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}