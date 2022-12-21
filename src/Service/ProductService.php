<?php

namespace App\Service;

use App\Dto\FilterDto;
use App\Dto\ProductDto;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Contract\Manager\ProductManagerInterface;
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
     * @param  DenormalizerInterface   $denormalizer
     * @param  ProductManagerInterface $productManager
     */
    public function __construct(
        DenormalizerInterface $denormalizer,
        ProductManagerInterface $productManager,
        ProductRepository $productRepository
    ) {
        $this->denormalizer = $denormalizer;
        $this->productManager = $productManager;
        $this->productRepository = $productRepository;
    }


    public function findDuplicateReference(Collection $data)
    {
        $duplicates = new ArrayCollection();
        foreach ($data as $item) {
            $productFilter = $this->denormalizer->denormalize($item, FilterDto::class);
            $references = $this->productManager->findWithFilters($productFilter);
            if (count($references) > 1) {
                $duplicates->add($references);
            }
        }
        return $duplicates;
    }

    public function mergeDuplicateReference(Collection $duplicates)
    {
        foreach ($duplicates as $references) {
            // dd($references);
            $first = $references->first();
            
            foreach ($references as $key => $reference) {

                if ($key !== 0) {
                    $first->addSeller($reference->getSeller()->first());
                    $this->productRepository->remove($reference);
                }
            }
        }
    }
}
