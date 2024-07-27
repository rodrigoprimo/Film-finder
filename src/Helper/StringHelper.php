<?php

namespace App\Helper;

class StringHelper
{
    /**
     * @return string
     * @param  string $name
     */
    public static function formatProductName(string $name): string
    {
        $formatted = self::removeDashes($name);
        $formatted = self::sanitizeFormat($formatted);
        return strtoupper($formatted);
    }

    /**
     * @return string
     * @param  string $string
     */
    public static function removeDashes(string $string): string
    {
        return preg_replace('/ - |-(?=\d)/', ' ', $string);
    }

    public static function sanitizeFormat(string $string): string
    {
        return str_replace(['35mm', '35MM'], '135', $string);
    }
}
