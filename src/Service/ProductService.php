<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\Product;
use App\Repository\PriceRepository;
use App\Repository\SellerRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DomCrawler\Crawler;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use App\Contract\Manager\ProductManagerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ProductService
{
    public function __construct(
        private ParameterBagInterface $parameters,
        private ProductManagerInterface $productManager,
        private ProductRepository $productRepository,
        private PriceRepository $priceRepository,
        private SellerRepository $sellerRepository,
        private EntityManagerInterface $entityManager,
        private DenormalizerInterface $denormalizer
    ) {
        $this->productManager = $productManager;
        $this->productRepository = $productRepository;
        $this->priceRepository = $priceRepository;
        $this->sellerRepository = $sellerRepository;
        $this->entityManager = $entityManager;
    }

    public function fetchReferenceFilmStock(): array
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $this->parameters->get('wiki_filmstock_url'));
        $headers = $crawler->filter('.mf-section-1 .wikitable tr')->first()->each(
            function (Crawler $node) {
                return $node->filter('th')->each(function (Crawler $node) {
                    return strtolower($node->text());
                });
            }
        );

        $data = $crawler->filter('.wikitable tr')->each(
            function (Crawler $node) {
                return $node->filter('td')->each(function (Crawler $node) {
                    return $node->text();
                });
            }
        );

        unset($data[0]);
        foreach ($data as $stockKey => $stock) {
            foreach ($stock as $key => $value) {
                $stock[$headers[0][$key]] =  $stock[$key];
                unset($stock[$key]);
            }
            $data[] = $stock;
            unset($data[$stockKey]);
        }
        
        return array_filter($data);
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
