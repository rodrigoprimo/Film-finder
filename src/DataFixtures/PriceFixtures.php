<?php

namespace App\DataFixtures;

use Faker\Factory;
use App\Entity\Price;
use App\Entity\Seller;
use App\Enum\SellerEnum;
use App\Manager\ProductManager;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PriceFixtures extends Fixture implements DependentFixtureInterface
{

    private ProductManager $productManager;

    public function __construct(ProductManager $productManager)
    {
        $this->productManager = $productManager;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $products = $this->productManager->findAllProducts();

        foreach ($products as $product) {
            $sellers = array();

            for ($i = 0; $i < rand(1, 4); $i++) {
                /** @var Seller $seller */
                $seller = $this->getReference((string) array_rand(SellerEnum::getAllChoices()));
                $sellers[] = $seller;
            }

            foreach ($sellers as $seller) {
                $price = new Price(
                    rand(10, 5000) / 100,
                    'EUR',
                    $product,
                    $seller,
                    (bool) rand(0, 1),
                    $faker->url(),
                );

                $price->setPreviousPrice(rand(10, 5000) / 100);

                $manager->persist($price);
            }
        }

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            ProductFixtures::class,
            SellerFixtures::class
        ];
    }
}
