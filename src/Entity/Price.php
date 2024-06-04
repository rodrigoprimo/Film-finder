<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\PriceRepository;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: PriceRepository::class)]
class Price
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Ignore] // Ignore property when denormalized
    public ?int $id = null;

    #[SerializedName('price')]
    #[ORM\Column]
    public ?float $currentPrice = null;

    #[ORM\Column(length: 255)]
    public ?string $currency = 'EUR';

    #[ORM\ManyToOne(inversedBy: 'prices', cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: true )]
    public ?Product $product = null;

    #[Ignore] // Ignore property when denormalized
    #[ORM\ManyToOne(inversedBy: 'prices', cascade:['persist'])]
    public ?Seller $seller = null;

    #[ORM\Column]
    public ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $productUrl = null;

    #[SerializedName('name')]
    #[ORM\Column(length: 255)]
    public ?string $label = null;

    #[ORM\Column(nullable: true)]
    public ?int $quantity = null;

    #[ORM\Column]
    public bool $spool = false;

    #[ORM\Column(nullable: true)]
    public ?float $spoolLength = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $format = null;

    #[ORM\Column(nullable: true)]
    public ?int $poses = null;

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

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function isSpool(): ?bool
    {
        return $this->spool;
    }

    public function setSpool(bool $spool): static
    {
        $this->spool = $spool;

        return $this;
    }

    public function getSpoolLength(): ?float
    {
        return $this->spoolLength;
    }

    public function setSpoolLength(?float $spoolLength): static
    {
        $this->spoolLength = $spoolLength;

        return $this;
    }

    public function getFormat(): ?string
    {
        return $this->format;
    }

    public function setFormat(?string $format): static
    {
        $this->format = $format;

        return $this;
    }

    public function getPoses(): ?int
    {
        return $this->poses;
    }

    public function setPoses(?int $poses): static
    {
        $this->poses = $poses;

        return $this;
    }
}
