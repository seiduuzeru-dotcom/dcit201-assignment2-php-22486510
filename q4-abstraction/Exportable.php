<?php
declare(strict_types=1);

// Name: Uzair Seidu
// Student ID: 22486510
// Question 4: Abstraction

interface Exportable
{
    public function export(array $records): string;

    public function getFileExtension(): string;
}