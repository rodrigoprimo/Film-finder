<?php

namespace App\Enum;

enum FormatEnum: string
{
    case FORMAT_35 = '35';
    case FORMAT_120 = '120';

    public static function getAllValues(): array
    {
        return array_column(FormatEnum::cases(), 'value');
    }

    public static function getAllChoices(): array
    {
        $choices = array();
        foreach (FormatEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}
