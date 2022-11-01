<?php

namespace App\Enum;

enum BrandEnum: string
{

    case ADOX = 'ADOX';
    case AGFA = 'AGFA';
    case AMBER = 'AMBER';
    case CINESTILL = 'CINESTILL';
    case DUBBLE = 'DUBBLE';
    case FILM_WASHI = 'FILM WASHI';
    case FOMAPAN = 'FOMAPAN';
    case FUJI = 'FUJI';
    case FULICOLOR = 'FUJICOLOR';
    case ILFORD = 'ILFORD';
    case KENTMERE = 'KENTMERE';
    case KODAK = 'KODAK';
    case KOSMO_FOTO = 'KOSMO FOTO';
    case LOMOCHROME = 'LOMOCHROME';
    case LOMOGRAPHY = 'LOMOGRAPHY';
    case NATION_PHOTO = 'NATION PHOTO';
    case REVOLOG = 'REVOLOG';
    case ROLLEI = 'ROLLEI';
    case SANTA_1000 = 'SANTA 1000';
    case STREET_CANDY = 'STREET CANDY';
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
