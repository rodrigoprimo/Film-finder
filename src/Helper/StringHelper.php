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
     * @param  string $reference
     */
    public static function formatProductReference(string $reference): string
    {
        
        return self::removeTarget($reference);
    }

    /**
     * @return string
     * @param  string $string
     */
    private static function removeDashes(string $string): string
    {
        return preg_replace('/ - |-(?=\d)/', ' ', $string);
    }

    /**
     * @return string
     * @param  string $string
     */
    private static function removeTarget(string $string): string
    {
        $target = array(
            'ISO',
            '1 ROULEAU',
            '1 FILM',
            'EXP'
        );

        return str_replace($target, '', trim($string));
    }
}
