<?php

namespace App\Manager;

use App\Dto\FilterDto;
use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use App\Entity\Product;

class ProductManager
{

    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

   /**
    * @return array <Product>
    */
    public function findAllProducts(): array
    {
        return $this->productRepository->findAll();
    }

    /**
     * @param  int  $id
     * @return Product
     */
    public function findOneById(int $id): Product {
        return $this->productRepository->findOneById($id);
    }

    /**
     * @param  FilterDto $dto
     * @return ArrayCollection
     */
    public function findWithFilters(FilterDto $dto): ArrayCollection{
        return $this->productRepository->findWithFilters($dto);
    }
}
