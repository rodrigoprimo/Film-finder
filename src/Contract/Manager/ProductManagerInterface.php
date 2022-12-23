<?php

namespace App\Contract\Manager;

use App\Dto\FilterDto;
use App\Dto\ProductDto;
use App\Entity\Product;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

interface ProductManagerInterface {

    /**
    * @return array <Product>
    */
    public function findAllProducts(): array;

    /**
     * @param  int  $id
     * @return Product
     */
    public function findOneById(int $id): Product;

    /**
     * @param  FilterDto $dto
     * @return Collection
     */
    public function findWithFilters(FilterDto $dto): Collection;

    /**
     * @param  ProductDto      $dto
     * @return Collection|null
     */
    public function findByReference(ProductDto $dto): ?Collection;
}

