<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(): string
    {
        return "Generated on " . date("Y-m-d H:i:s");
    }
}