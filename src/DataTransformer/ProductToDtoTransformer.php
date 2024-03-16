<?php

namespace App\DataTransformer;

use App\Dto\ProductDto;
use App\Entity\RawProduct;
use Symfony\Component\Form\DataTransformerInterface;

class ProductToDtoTransformer implements DataTransformerInterface
{
    /**
     * @param  mixed      $value
     * @return ProductDto|null
     */
    public function transform($value): ?ProductDto
    {
        if (null === $value) {
            return null;
        }

        $dto = new ProductDto();
        $dto->name = $value['name'];
        $dto->price = $value['price'];
        $dto->isAvailable = $value['isAvailable'];
        $dto->productUrl = $value['productUrl'];
        $dto->seller = $value['seller'];

        return $dto;
    }

   /**
    * @param  mixed      $value
    * @return RawProduct|null
    */
    public function reverseTransform($value): ?RawProduct
    {
        if (null === $value) {
            return null;
        }

        $product = new RawProduct();
        $product->setName($value->name);
        $product->setPrice($value->price);
        $product->setIsAvailable($value->isAvailable);
        $product->setProductUrl($value->productUrl);
        $product->setSeller($value->seller);

        return $product;
    }
}
