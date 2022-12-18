<?php

namespace App\Enum;

enum SensibilityEnum: string
{
    case ISO_8 = '8';
    case ISO_12 = '12';
    case ISO_13 = '13';
    case ISO_25 = '25';
    case ISO_50 = '50';
    case ISO_64 = '64';
    case ISO_80 = '80';
    case ISO_100 = '100';
    case ISO_125 = '125';
    case ISO_160 = '160';
    case ISO_200 = '200';
    case ISO_400 = '400';
    case ISO_500 = '500';
    case ISO_640 = '640';
    case ISO_800 = '800';
    case ISO_1000 = '1000';
    case ISO_1600 = '1600';
    case ISO_2000 = '2000';
    case ISO_3200 = '3200';

    /**
     * @return array<string>
     */
    public static function getAllValues(): array
    {
        return array_column(SensibilityEnum::cases(), 'value');
    }

    /**
     * @return array<string>
     */
    public static function getAllChoices(): array
    {
        $choices = array();
        foreach (SensibilityEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}
