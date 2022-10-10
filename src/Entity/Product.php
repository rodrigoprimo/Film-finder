<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?float $price = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reference = null;

    #[ORM\Column]
    private ?bool $isAvailable = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $sensibility = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $format = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?int $poses = null;

    #[ORM\Column(length: 255)]
    private ?string $brand = null;

    #[ORM\ManyToMany(targetEntity: Seller::class, inversedBy: 'products')]
    private Collection $seller;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $productUrl = null;

  

    public function __construct(
       // string $name,
      //  float $price,
      //  bool $isAvailable,
      //  string $productUrl
        )
    {
        $this->seller = new ArrayCollection();
      //  $this->name = $name;
      //  $this->price = $price;
      //  $this->isAvailable = $isAvailable;
      //  $this->productUrl = $productUrl;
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

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }

    public function isIsAvailable(): ?bool
    {
        return $this->isAvailable;
    }

    public function setIsAvailable(bool $isAvailable): self
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }

    public function getSensibility(): ?string
    {
        return $this->sensibility;
    }

    public function setSensibility(?string $sensibility): self
    {
        $this->sensibility = $sensibility;

        return $this;
    }

    public function getFormat(): ?string
    {
        return $this->format;
    }

    public function setFormat(?string $format): self
    {
        $this->format = $format;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getPoses(): ?int
    {
        return $this->poses;
    }

    public function setPoses(?int $poses): self
    {
        $this->poses = $poses;

        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): self
    {
        $this->brand = $brand;

        return $this;
    }

 
    /**
     * @return Collection<int, Seller>
     */
    public function getSeller(): Collection
    {
        return $this->seller;
    }

    public function addSeller(Seller $seller): self
    {
        if (!$this->seller->contains($seller)) {
            $this->seller->add($seller);
        }

        return $this;
    }

    public function removeSeller(Seller $seller): self
    {
        $this->seller->removeElement($seller);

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
