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
        return strtoupper($formatted);
    }

    /**
     * @return string
     * @param  string $string
     */
    private static function removeDashes(string $string): string
    {
        return preg_replace('/ - |-(?=\d)/', ' ', $string);
    }
}
