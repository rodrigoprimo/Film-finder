<?php

namespace App\Entity;

use App\Repository\PriceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PriceRepository::class)]
class Price
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $currentPrice = null;

    #[ORM\Column(nullable: true)]
    private ?float $previousPrice = null;

    #[ORM\Column(length: 255)]
    private ?string $currency = null;

    #[ORM\ManyToOne(inversedBy: 'prices')]
    #[ORM\JoinColumn(nullable: false, onDelete: "cascade" )]
    private ?Product $product = null;

    #[ORM\ManyToOne(inversedBy: 'prices', fetch:'EAGER')]
    private ?Seller $seller = null;

    #[ORM\Column]
    private ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $productUrl = null;

    public function __construct(
        float $currentPrice,
        string $currency,
        Product $product,
        Seller $seller,
        bool $isAvailable,
        string $productUrl
        )
    {
        $this->currentPrice = $currentPrice;
        $this->currency = $currency;
        $this->product = $product;
        $this->seller = $seller;
        $this->isAvailable = $isAvailable;
        $this->productUrl = $productUrl;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCurrentPrice(): ?float
    {
        return $this->currentPrice;
    }

    public function setCurrentPrice(float $currentPrice): self
    {
        $this->currentPrice = $currentPrice;

        return $this;
    }

    public function getPreviousPrice(): ?float
    {
        return $this->previousPrice;
    }

    public function setPreviousPrice(?float $previousPrice): self
    {
        $this->previousPrice = $previousPrice;

        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    public function getSeller(): ?Seller
    {
        return $this->seller;
    }

    public function setSeller(?Seller $seller): self
    {
        $this->seller = $seller;

        return $this;
    }

    public function isAvailable(): ?bool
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

    public function setProductUrl(?string $productUrl): self
    {
        $this->productUrl = $productUrl;

        return $this;
    }
}
