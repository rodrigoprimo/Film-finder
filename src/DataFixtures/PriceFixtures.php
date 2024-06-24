<?php

namespace App\DataFixtures;

use App\Entity\Price;
use App\Repository\ProductRepository;
use App\Repository\SellerRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PriceFixtures extends Fixture
{
    public function __construct(
        private ProductRepository $productRepository,
        private SellerRepository $sellerRepository
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $price = new Price();
            $testProduct = $this->productRepository->findOneBy(['id' => $i]);
            $testSeller = $this->sellerRepository->findOneBy([]);
            $price->setProduct($testProduct)
                ->setCurrentPrice(5)
                ->setLabel('test_price_' . $i)
                ->setQuantity(1)
                ->setFormat('135')
                ->setPoses(36)
                ->setIsAvailable(true)
                ->setSeller($testSeller);
            $manager->persist($price);
        }
        $manager->flush();
    }
}
