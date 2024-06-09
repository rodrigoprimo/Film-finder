<?php

namespace App\Model;

class StockModel
{
    public ?string $fullLabel = null;
    public ?string $name = null;
    public ?string $brand = null;
    public ?string $sensibility = null;
    public ?string $format = null;
    public ?string $poses = null;
    public ?int $quantity = 1;
    public bool $spool = false;
    public ?string $spoolLength = null;

    /**
     * Get the value of fullLabel
     */
    public function getFullLabel(): ?string
    {
        return $this->fullLabel;
    }

    /**
     * Set the value of fullLabel
     *
     * @return  self
     */
    public function setFullLabel(?string $fullLabel): self
    {
        $this->fullLabel = $fullLabel;

        return $this;
    }

    /**
     * Get the value of name
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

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
    public function setBrand(?string $brand): self
    {
        $this->brand = $brand;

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
    public function setSensibility(?string $sensibility): self
    {
        $this->sensibility = $sensibility;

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
    public function setFormat(?string $format): self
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
    public function setPoses(?string $poses): self
    {
        $this->poses = $poses;

        return $this;
    }

    /**
     * Get the value of quantity
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * Set the value of quantity
     *
     * @return  self
     */
    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get the value of spool
     */
    public function getSpool(): bool
    {
        return $this->spool;
    }

    /**
     * Set the value of spool
     *
     * @return  self
     */
    public function setSpool(bool $spool): self
    {
        $this->spool = $spool;

        return $this;
    }

    /**
     * Get the value of spoolLength
     */
    public function getSpoolLength(): ?string
    {
        return $this->spoolLength;
    }

    /**
     * Set the value of spoolLength
     *
     * @return  self
     */
    public function setSpoolLength(?string $spoolLength): self
    {
        $this->spoolLength = $spoolLength;

        return $this;
    }
}
