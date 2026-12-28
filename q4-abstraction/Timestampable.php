<?php
// Name: Daniel Gyasi | Student ID: 22442417 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}