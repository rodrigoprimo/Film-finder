<?php

namespace App\Contract\Manager;

use App\Dto\FilterDto;
use App\Entity\Product;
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
     * @return ArrayCollection
     */
    public function findWithFilters(FilterDto $dto): ArrayCollection;
}

