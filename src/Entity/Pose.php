<?php

namespace App\Entity;

use App\Repository\PoseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PoseRepository::class)]
class Pose
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $pose = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPose(): ?int
    {
        return $this->pose;
    }

    public function setPose(int $pose): static
    {
        $this->pose = $pose;

        return $this;
    }

    public function __toString()
    {
        return (string) $this->getPose();
    }
}
