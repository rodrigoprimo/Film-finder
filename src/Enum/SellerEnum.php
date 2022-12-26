<?php

namespace App\Enum;

enum SellerEnum: string {
    
    case NATION_PHOTO = 'Nation Photo';
    case LABO_ARGENTIQUE = 'Labo Argentique';
    case DIGIT_PHOTO = 'Digit-photo';
    case DIGIXO = 'Digixo';
    case AMAZON = 'Amazon';

    /**
     * @return array<string>
     */
    public static function getAllValues(): array
    {
        return array_column(SellerEnum::cases(), 'value');
    }

    /**
     * @return array<string>
     */
    public static function getAllChoices(): array
    {
        $choices = array();
        foreach (SellerEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}