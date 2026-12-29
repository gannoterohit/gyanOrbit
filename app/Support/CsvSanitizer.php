<?php

namespace App\Support;

class CsvSanitizer
{
    public static function cell(mixed $value): string
    {
        $str = (string) ($value ?? '');

        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }

    /**
     * @param  array<int, mixed>  $row
     * @return array<int, string>
     */
    public static function row(array $row): array
    {
        return array_map(static fn (mixed $v): string => self::cell($v), $row);
    }
}
