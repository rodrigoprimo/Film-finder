<?php

namespace App\DataFixtures;

use App\Entity\Price;
use App\Manager\ProductManager;
use App\Repository\ProductRepository;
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

        $products = $this->productManager->findAllProducts();

        foreach ($products as $product) {

            $sellers = $product->getSeller();

            foreach ($sellers as $seller) {

                $price = new Price(
                    rand(10, 5000) / 100,
                    'EUR',
                    $product,
                    $seller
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
