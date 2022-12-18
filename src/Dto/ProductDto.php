<?php

namespace App\Dto;

class ProductDto
{

    /**
     * @var string
     */
    public string $name;

    /**
     * @var float
     */
    public float $price;

    /**
     * @var boolean
     */
    public bool $isAvailable;

    /**
     * @var string
     */
    public string $productUrl;

    /**
     * @var string|null
     */
    public ?string $brand = null;

    /**
     * @var string|null
     */
    public ?string $format = null;

    /**
     * @var string|null
     */
    public ?string $poses = null;

    /**
     * @var string|null
     */
    public ?string $sensibility = null;

    /**
     * @var string
     */
    public string $seller;

    /**
     * @var string|null
     */
    public ?string $reference = null; 

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return ProductDto
     * @param  string     $name
     */
    public function setName(string $name): ProductDto
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return float
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @return ProductDto
     * @param  float      $price
     */
    public function setPrice(float $price): ProductDto
    {
        $this->price = $price;

        return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAvailable(): bool
    {
        return $this->isAvailable;
    }

    /**
     * @return ProductDto
     * @param  boolean    $isAvailable
     */
    public function setIsAvailable(bool $isAvailable): ProductDto
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }

    /**
     * @return string
     */
    public function getProductUrl(): string
    {
        return $this->productUrl;
    }

    /**
     * @return ProductDto
     * @param  string     $productUrl
     */
    public function setProductUrl(string $productUrl): ProductDto
    {
        $this->productUrl = $productUrl;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getBrand(): ?string
    {
        return $this->brand;
    }

    /**
     * @return ProductDto
     * @param  string|null $brand
     */
    public function setBrand(?string $brand): ProductDto
    {
        $this->brand = $brand;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFormat(): ?string
    {
        return $this->format;
    }

    /**
     * @return ProductDto
     * @param  string|null $format
     */
    public function setFormat(?string $format): ProductDto
    {
        $this->format = $format;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPoses(): ?string
    {
        return $this->poses;
    }

   /**
    * @return ProductDto
    * @param  string|null $poses
    */
    public function setPoses(?string $poses): ProductDto
    {
        $this->poses = $poses;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getSensibility(): ?string
    {
        return $this->sensibility;
    }

    /**
     * @return ProductDto
     * @param  string|null $sensibility
     */
    public function setSensibility(?string $sensibility): ProductDto
    {
        $this->sensibility = $sensibility;

        return $this;
    }

    /**
     * @return string
     */
    public function getSeller(): string
    {
        return $this->seller;
    }

    /**
     * @return ProductDto
     * @param  string     $seller
     */
    public function setSeller(string $seller): ProductDto
    {
        $this->seller = $seller;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference;
    }

    /**
     * @return ProductDto
     * @param  string|null $reference
     */
    public function setReference(?string $reference): ProductDto
    {
        $this->reference = $reference;

        return $this;
    }
}
