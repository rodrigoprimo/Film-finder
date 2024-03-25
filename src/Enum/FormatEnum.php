<?php

namespace App\Enum;

enum FormatEnum: string
{
    case FORMAT_135 = '135';
    case FORMAT_35MM = '35MM';
    case FORMAT_110 = '110';
    case FORMAT_120 = '120';
    case FORMAT_127 = '127';
    case FORMAT_4_5 = '4x5"';
    case FORMAT_5_7 = '5x7"';
    case FORMAT_8_10 = '8x10"';
    case FORMAT_SHEETFILM = 'Sheet film';
    case FORMAT_POLA = '107x88mm';
    case FORMAT_INSTAX_MINI = '46mmx62mm';
    case FORMAT_INSTAX_WIDE = '99mm×62mm';

    /**
     * @return array<string>
     */
    public static function getAllValues(): array
    {
        return array_column(FormatEnum::cases(), 'value');
    }

    /**
     * @return array<string>
     */
    public static function getAllChoices(): array
    {
        $choices = array();
        foreach (FormatEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}
