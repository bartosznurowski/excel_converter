<?php

namespace App\Services;

class ExcelConverter
{
    public function convert(string $cell): string
    {
        preg_match('/^([A-Z]+)([0-9]+)$/', strtoupper($cell), $matches);

        $letters = $matches[1];
        $row = (int) $matches[2];

        $columnNumber = 0;
        $length = strlen($letters);

        for ($i = 0; $i < $length; $i++) {
            $columnNumber *= 26;
            $columnNumber += ord($letters[$i]) - 64;
        }

        return $columnNumber . '.' . $row;
    }
}
