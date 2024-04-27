<?php

namespace App\Enum;

enum PosesEnum: string
{
    case POSES_24 = '24';
    case POSES_27 = '27';
    case POSES_36 = '36';
    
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
