<?php

namespace App\Dto;

use App\Entity\Product;

class PriceDto
{

    public ?string $name;
    
    public float $price;

    public bool $isAvailable;

    public string $productUrl;

    public string $seller;

    public ?int $productId = null;

    public function getName(): ?string
    {
        return $this->name;
    }
 
    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }
    
    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): PriceDto
    {
        
        $this->price = $price;
        return $this;
    }

    public function getIsAvailable(): bool
    {
        return $this->isAvailable;
    }

    public function setIsAvailable(bool $isAvailable): PriceDto
    {
        $this->isAvailable = $isAvailable;
        return $this;
    }

    public function getProductUrl(): string
    {
        return $this->productUrl;
    }

    public function setProductUrl(string $productUrl): PriceDto
    {
        $this->productUrl = $productUrl;
        return $this;
    }

    public function getSeller(): string
    {
        return $this->seller;
    }

    public function setSeller(string $seller): PriceDto
    {
        $this->seller = $seller;
        return $this;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function setProductId(int $productId): PriceDto
    {
        $this->productId = $productId;
        return $this;
    }
}
