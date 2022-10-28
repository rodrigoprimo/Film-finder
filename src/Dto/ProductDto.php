<?php

namespace App\Dto;

class ProductDto
{

    public string $name;

    public float $price;

    public bool $isAvailable;

    public string $productUrl;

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
}