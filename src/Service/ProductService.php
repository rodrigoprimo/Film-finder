<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\Product;
use App\Repository\PriceRepository;
use App\Repository\SellerRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ProductService
{
    /**
     * @param  ParameterBagInterface  $parameters
     * @param  ProductRepository      $productRepository
     * @param  PriceRepository        $priceRepository
     * @param  SellerRepository       $sellerRepository
     * @param  EntityManagerInterface $entityManager
     * @param  DenormalizerInterface  $denormalizer
     */
    public function __construct(
        private ParameterBagInterface $parameters,
        private ProductRepository $productRepository,
        private PriceRepository $priceRepository,
        private SellerRepository $sellerRepository,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function createOrUpdate(array $item): void
    {
        $seller = $this->sellerRepository->findOneBy(array('name' => $item->getSeller()));
        $product = $this->productRepository->findOneBy(array('name' => $item->getName()));
       // if (!$registeredProduct) {
            $product = new Product();
            $product->setName($item->getName())
            ->setIso($item->getSensibility())
            ->setFormat($item->getFormat())
            ->setProcess('none')
            ->setPoses($item->getPoses())
            ->setBrand($item->getBrand());

            $price = new Price(
                $item->getPrice(),
                'EUR',
                $product,
                $seller,
                $item->getIsAvailable(),
                $item->getProductUrl(),
            );
           // $this->entityManager->persist($item);
            $this->entityManager->persist($price);
         /* }  else {
            $registeredPrice = $this->priceRepository->findOneBy([
                'seller' => $seller,
                'product' => $registeredProduct
            ]);
            $registeredPrice->setPreviousPrice($registeredPrice->getCurrentPrice())
                ->setCurrentPrice($item->getPrice())
                ->setIsAvailable($item->getIsAvailable());

            $registeredProduct->setUpdatedAt(new DateTimeImmutable());

            $this->entityManager->persist($registeredProduct);
            $this->entityManager->persist($registeredPrice);
        } */
    }
}
