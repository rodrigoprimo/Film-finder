<?php

namespace App\Entity;

use App\Repository\SensibilityRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SensibilityRepository::class)]
class Sensibility
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $sensibility = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSensibility(): ?int
    {
        return $this->sensibility;
    }

    public function setSensibility(int $sensibility): static
    {
        $this->sensibility = $sensibility;

        return $this;
    }

    public function __toString()
    {
        return (string) $this->getSensibility();
    }
}
