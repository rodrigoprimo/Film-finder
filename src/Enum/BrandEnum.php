<?php

namespace App\Enum;

enum BrandEnum: string
{
    case ADOX = 'ADOX';
    case AGFA = 'AGFA';
    case AMBER = 'AMBER';
    case ARGENTI = 'ARGENTI';
    case BERGGER = 'BERGGER';
    case CATLABS = 'CATLABS';
    case CINESTILL = 'CINESTILL';
    case DUBBLE = 'DUBBLE';
    case FERRANIA = 'FERRANIA';
    case FILM_WASHI = 'FILM WASHI';
    case FOMA = 'FOMA';
    case FOMAPAN = 'FOMAPAN';
    case FUJI = 'FUJI';
    case FUJIFILM = 'FUJIFILM';
    case ILFORD = 'ILFORD';
    case KENTMERE = 'KENTMERE';
    case KODAK = 'KODAK';
    case KOSMO_FOTO = 'KOSMO FOTO';
    case LOMOCHROME = 'LOMOCHROME';
    case LOMOGRAPHY = 'LOMOGRAPHY';
    case NATION_PHOTO = 'NATION PHOTO';
    case ORWO = 'ORWO';
    case POLAROID = 'POLAROID';
    case REVOLOG = 'REVOLOG';
    case ROLLEI = 'ROLLEI';
    case SANTA_1000 = 'SANTA 1000';
    case SANTACOLOR = 'SANTACOLOR100';
    case STREET_CANDY = 'STREET CANDY';
    case SILBERSALZ = 'SILBERSALZ';
    case YODICA = 'YODICA';


    /**
     * Undocumented function
     *
     * @return array<string>
     */
    public static function getAllValues(): array
    {
        return array_column(BrandEnum::cases(), 'value');
    }

    /**
     * Undocumented function
     *
     * @return array<string>
     */
    public static function getAllChoices(): array
    {
        foreach (BrandEnum::cases() as $choice) {
            $choices[$choice->value] = $choice->value;
        }
        return $choices;
    }
}
