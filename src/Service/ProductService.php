<?php

namespace App\Service;

use App\Entity\Price;
use App\Dto\FilterDto;
use DateTimeImmutable;
use App\Dto\ProductDto;
use App\Entity\Product;
use Doctrine\ORM\EntityManager;
use App\Repository\PriceRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Contract\Manager\ProductManagerInterface;
use App\Repository\SellerRepository;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class ProductService
{

    /**
     * @var DenormalizerInterface
     */
    private DenormalizerInterface $denormalizer;

    /**
     * @var ProductManagerInterface
     */
    private ProductManagerInterface $productManager;

    /**
     * @var ProductRepository
     */
    private ProductRepository $productRepository;

    /**
     * @var PriceRepository
     */
    private PriceRepository $priceRepository;

    /**
     * @var SellerRepository
     */
    private SellerRepository $sellerRepository;

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @param  DenormalizerInterface   $denormalizer
     * @param  ProductManagerInterface $productManager
     * @param  ProductRepository       $productRepository
     * @param  PriceRepository         $priceRepository
     * @param  SellerRepository        $sellerRepository
     * @param  EntityManagerInterface  $entityManager
     */
    public function __construct(
        DenormalizerInterface $denormalizer,
        ProductManagerInterface $productManager,
        ProductRepository $productRepository,
        PriceRepository $priceRepository,
        SellerRepository $sellerRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->denormalizer = $denormalizer;
        $this->productManager = $productManager;
        $this->productRepository = $productRepository;
        $this->priceRepository = $priceRepository;
        $this->sellerRepository = $sellerRepository;
        $this->entityManager = $entityManager;
    }


    public function findDuplicateReference(Collection $data)
    {
        $duplicates = new ArrayCollection();
        foreach ($data as $item) {
            if ($item->getFormat() && $item->getPoses() && $item->getSensibility()) {
                $mainReference = $this->productManager->findByReference($item);
                if (!$mainReference->isEmpty()) {
                    $duplicates->add(new ArrayCollection(array('main' => $mainReference, 'duplicate' => $item)));
                }
            }
        }
        return $duplicates;
    }

    /**
     * @param  Collection $data
     * @return void
     */
    public function mergeAndRemoveDuplicateReferences(Collection $data): void
    {
        $duplicates = $this->findDuplicateReference($data);
        foreach ($duplicates as $reference) {
            $mainReference = $reference->get('main')->first();
            $duplicateReference = $reference->get('duplicate');
            $seller = $this->sellerRepository->findOneBy(array('name' => $duplicateReference->getSeller()));
            $price = new Price(
                $duplicateReference->getPrice(),
                'EUR',
                $mainReference,
                $seller,
                $duplicateReference->getIsAvailable(),
                $duplicateReference->getProductUrl()
            );
            $mainReference->addPrice($price);
            $this->entityManager->persist($price);
            $data->removeElement($duplicateReference);
        }
        $this->entityManager->flush();
    }

    /**
     * @return void
     * @param  ProductDto $item
     */
    public function createOrUpdate(ProductDto $item): void
    {
        $seller = $this->sellerRepository->findOneBy(array('name' => $item->getSeller()));
        $registeredProduct = $this->productRepository->findOneBy(array('name' => $item->getName()));

        if (!$registeredProduct) {
            $product = new Product(
                $item->getName(),
                $item->getBrand(),
                $item->getFormat(),
                $item->getPoses(),
                $item->getSensibility(),
                $item->getReference()
            );

            $product->setCreatedAt(new DateTimeImmutable());
            $product->addSeller($seller);

            $price = new Price(
                $item->getPrice(),
                'EUR',
                $product,
                $seller,
                $item->getIsAvailable(),
                $item->getProductUrl(),
            );

            $this->entityManager->persist($product);
            $this->entityManager->persist($price);
        } else {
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
        }
    }
}
