<?php

namespace App\Enum;

enum FormatEnum: string
{
    case FORMAT_35 = '135';
    case FORMAT_120 = '120';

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
