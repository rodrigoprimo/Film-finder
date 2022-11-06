<?php

namespace App\DataFixtures;

use Faker\Factory;
use DateTimeImmutable;
use App\Entity\Product;
use App\Enum\BrandEnum;
use App\Enum\PosesEnum;
use App\Enum\FormatEnum;
use App\Enum\SensibilityEnum;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class ProductFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 150; $i++) {

            $randomBrand = array_rand(BrandEnum::getAllChoices());
            $randomPoses = array_rand(PosesEnum::getAllChoices());
            $randomSensibility =  array_rand(SensibilityEnum::getAllChoices());
            $randomFormat = array_rand(FormatEnum::getAllChoices());

            $randomProductName = $randomBrand . ' ' . $randomSensibility . ' ' . $randomFormat . ' ' . $randomPoses .  ' - ' . $faker->lastName();

            $product = new Product(
                $randomBrand,
                $randomProductName,
                rand(0, 1),
                $faker->url(),
                $randomFormat,
                $randomPoses,
                $randomSensibility
            );

            $product->setCreatedAt(new DateTimeImmutable());

            for($j = 0; $j < rand(1, 4); $j++ ){
                $product->addSeller($this->getReference(array_rand(SellerFixtures::SELLER_LIST)));
            }
         
            $manager->persist($product);

            $this->addReference('product_'. $i, $product);
        }


        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            SellerFixtures::class
        ];
    }
}
