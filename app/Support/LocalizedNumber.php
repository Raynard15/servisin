<?php

namespace App\Support;

class LocalizedNumber
{
    public static function integer(mixed $value): mixed
    {
        if ($value === null || $value === '') return $value;

        return str_replace(['.', ',', ' '], '', (string) $value);
    }

    public static function decimal(mixed $value): mixed
    {
        if ($value === null || $value === '') return $value;

        $value = trim((string) $value);
        if (str_contains($value, ',')) {
            return str_replace(',', '.', str_replace(['.', ' '], '', $value));
        }

        if (preg_match('/^\d{1,3}(?:\.\d{3})+$/', $value)) {
            return str_replace('.', '', $value);
        }

        return $value;
    }
}
