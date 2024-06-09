<?php

namespace App\DataFixtures;

use App\Entity\Seller;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class SellerFixtures extends Fixture implements FixtureGroupInterface
{
    public const SELLER_LIST = array(
        'Nation Photo' => 'https://www.nationphoto.com/',
        'Labo Argentique' => 'https://labo-argentique.com/',
        'Digit-photo' => 'https://www.digit-photo.com/',
        'Digixo' => 'https://www.digixo.com/',
        'Amazon' => 'https://www.amazon.fr/'
    );

    /**
     * @param  ObjectManager $manager
     * @return void
     */
    public function load(ObjectManager $manager): void
    {
        foreach (self::SELLER_LIST as $key => $value) {
            $seller = new Seller();
            $seller->setName($key)
                ->setUrl($value);

            $this->addReference($key, $seller);
            $manager->persist($seller);
        }


        $manager->flush();
    }

    /**
     * @return array<string>
     */
    public static function getGroups(): array
    {
        return ['seller'];
    }
}
