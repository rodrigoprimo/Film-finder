<?php

namespace App\Entity;

use App\Entity\Seller;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\RawProductRepository;

#[ORM\Entity(repositoryClass: RawProductRepository::class)]
class RawProduct
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    public ?string $name = null;

    #[ORM\Column]
    public ?float $price = null;

    #[ORM\Column]
    public ?bool $isAvailable = null;

    #[ORM\Column(length: 255)]
    public ?string $productUrl = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public ?Seller $seller = null;

    public function __construct(string $name, float $price, bool $isAvailable, string $productUrl, Seller $seller){
        $this->name = $name;
        $this->price = $price;
        $this->isAvailable = $isAvailable;
        $this->productUrl = $productUrl;
        $this->seller = $seller;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getIsAvailable(): ?bool
    {
        return $this->isAvailable;
    }

    public function setIsAvailable(bool $isAvailable): self
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }

    public function getProductUrl(): ?string
    {
        return $this->productUrl;
    }

    public function setProductUrl(string $productUrl): self
    {
        $this->productUrl = $productUrl;

        return $this;
    }

    public function getSeller(): ?Seller
    {
        return $this->seller;
    }

    public function setSeller(?Seller $seller): static
    {
        $this->seller = $seller;

        return $this;
    }

    
}
