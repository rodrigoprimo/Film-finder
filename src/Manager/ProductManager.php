<?php

namespace App\Manager;

use App\Dto\FilterDto;
use App\Dto\ProductDto;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Contract\Manager\ProductManagerInterface;

class ProductManager implements ProductManagerInterface
{
    /**
     * @var ProductRepository
     */
    private ProductRepository $productRepository;

    /**
     * @param  ProductRepository $productRepository
     */
    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * {@inheritDoc}
     */
    public function findAllProducts(): array
    {
        return $this->productRepository->findAll();
    }

    /**
     * {@inheritDoc}
     */
    public function findOneById(int $id): Product
    {
        return $this->productRepository->findOneById($id);
    }

    /**
     * {@inheritDoc}
     */
    public function findWithFilters(FilterDto $dto): Collection
    {
        return $this->productRepository->findWithFilters($dto);
    }

    /**
     * {@inheritDoc}
     */
    public function findByReference(ProductDto $dto): ?Collection
    {
        return $this->productRepository->findByReference($dto);
    }
}
