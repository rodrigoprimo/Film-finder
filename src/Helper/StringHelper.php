<?php

namespace App\Helper;


class StringHelper
{

    public static function formatProductName(string $name): string
    {
        $formatted = self::removeDashes($name);
        return strtoupper($formatted);
    }

    public static function formatProductReference(string $reference): string
    {
        return self::removeTarget($reference);
    }

    private static function removeDashes(string $string)
    {
        return preg_replace('/ - |-(?=\d)/', ' ', $string);
    }

    private static function removeTarget(string $string)
    {
        $target = array(
            'ISO',
            '1 ROULEAU',
            '1 FILM',
            'EXP'
        );
        return str_replace($target, '', $string);
    }
}
