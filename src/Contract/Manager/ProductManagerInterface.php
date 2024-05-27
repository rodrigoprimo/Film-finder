<?php

namespace App\Contract\Manager;

use App\Dto\FilterDto;
use App\Entity\Product;
use App\Model\FilterModel;
use Doctrine\Common\Collections\Collection;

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
    public function findWithFilters(FilterModel $dto): Collection;
}

