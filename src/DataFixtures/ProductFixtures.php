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

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 150; $i++) {

            $randomBrand = (string) array_rand(BrandEnum::getAllChoices());
            $randomPoses = (string) array_rand(PosesEnum::getAllChoices());
            $randomSensibility = (string) array_rand(SensibilityEnum::getAllChoices());
            $randomFormat = (string) array_rand(FormatEnum::getAllChoices());

            $randomProductName = $randomBrand . ' ' . $randomSensibility . ' ' . $randomFormat . ' ' . $randomPoses .  ' - ' . $faker->lastName();

            $product = new Product(
                $randomBrand,
                $randomProductName,
                $randomFormat,
                $randomPoses,
                $randomSensibility,
                'ref_' . $i
            );

            $product->setCreatedAt(new DateTimeImmutable());

            $manager->persist($product);

            $this->addReference('product_' . $i, $product);
        }


        // $manager->flush();
    }
}
