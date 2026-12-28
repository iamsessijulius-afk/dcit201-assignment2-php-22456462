<?php
declare(strict_types=1);
// Name: Julius Epiphane Sessi
// Student ID: 22456462
// Question 4: Abstraction (Report Exporters)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
