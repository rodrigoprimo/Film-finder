<?php

namespace App\Enum;

enum PosesEnum: string
{
    case POSES_24 = '24';
    case POSES_36 = '36';
    case POSES_27_SUC = 'Single use camera - 27 poses';
    case SPOOL_10FT = '100ft';
    case SPOOL_30_5M = '30.5m';
    case SPOOL_17M = '17m';
    


    /**
     * @return array<string>
     */
    public static function getAllChoices(): array
    {
        $choices = array();
        foreach (PosesEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}
