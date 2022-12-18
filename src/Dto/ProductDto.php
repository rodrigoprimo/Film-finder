<?php

namespace App\Dto;

class ProductDto
{

    public string $name;

    public float $price;

    public bool $isAvailable;

    public string $productUrl;

    public ?string $brand = null;

    public ?string $format = null;

    public ?string $poses = null;

    public ?string $sensibility = null;

    public string $seller;

    public ?string $reference = null; 

    /**
     * Get the value of name
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */
    public function setName(string $name): ProductDto
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get the value of price
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * Set the value of price
     *
     * @return  self
     */
    public function setPrice(float $price): ProductDto
    {
        $this->price = $price;

        return $this;
    }

    /**
     * Get the value of isAvailable
     */
    public function getIsAvailable(): bool
    {
        return $this->isAvailable;
    }

    /**
     * Set the value of isAvailable
     *
     * @return  self
     */
    public function setIsAvailable(bool $isAvailable): ProductDto
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }

    /**
     * Get the value of url
     */
    public function getProductUrl(): string
    {
        return $this->productUrl;
    }

    /**
     * Set the value of url
     *
     * @return  self
     */
    public function setProductUrl(string $productUrl): ProductDto
    {
        $this->productUrl = $productUrl;

        return $this;
    }

    /**
     * Get the value of brand
     */
    public function getBrand(): ?string
    {
        return $this->brand;
    }

    /**
     * Set the value of brand
     *
     * @return  self
     */
    public function setBrand(?string $brand): ProductDto
    {
        $this->brand = $brand;

        return $this;
    }

    /**
     * Get the value of format
     */
    public function getFormat(): ?string
    {
        return $this->format;
    }

    /**
     * Set the value of format
     *
     * @return  self
     */
    public function setFormat(?string $format): ProductDto
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get the value of poses
     */
    public function getPoses(): ?string
    {
        return $this->poses;
    }

    /**
     * Set the value of poses
     *
     * @return  self
     */
    public function setPoses(?string $poses): ProductDto
    {
        $this->poses = $poses;

        return $this;
    }

    /**
     * Get the value of sensibility
     */
    public function getSensibility(): ?string
    {
        return $this->sensibility;
    }

    /**
     * Set the value of sensibility
     *
     * @return  self
     */
    public function setSensibility(?string $sensibility): ProductDto
    {
        $this->sensibility = $sensibility;

        return $this;
    }

    public function getSeller(): string
    {
        return $this->seller;
    }

    public function setSeller(string $seller): ProductDto
    {
        $this->seller = $seller;
        return $this;
    }

    /**
     * Get the value of reference
     */ 
    public function getReference()
    {
        return $this->reference;
    }

    /**
     * Set the value of reference
     *
     * @return  self
     */ 
    public function setReference($reference)
    {
        $this->reference = $reference;

        return $this;
    }
}
