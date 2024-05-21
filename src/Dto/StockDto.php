<?php

namespace App\Dto;

class StockDto
{
    public ?string $fullLabel = null;
    public ?string $name = null;
    public ?string $brand = null;
    public ?string $sensibility = null;
    public ?string $format = null;
    public ?string $poses = null;
    public ?string $url = null;
    public ?string $price = null;
    public ?string $currency = 'EUR';
    public ?int $quantity = 1;
    public bool $isAvailable = false;
    public bool $spool = false;
    public ?string $spoolLength = null;

    public function __construct(
        string $fullLabel,
        ?string $brand,
        ?string $format,
        ?string $name,
        ?string $poses,
        ?string $sensibility,
        ?int $quantity,
        ?bool $spool,
        ?string $spoolLength
    ) {
        $this->fullLabel = $fullLabel;
        $this->brand = $brand;
        $this->format = $format;
        $this->name = $name;
        $this->poses = $poses;
        $this->sensibility = $sensibility;
        $this->quantity = $quantity;
        $this->spool = $spool;
        $this->spoolLength = $spoolLength;
    }

    /**
     * Get the value of fullLabel
     */
    public function getFullLabel()
    {
        return $this->fullLabel;
    }

    /**
     * Set the value of fullLabel
     *
     * @return  self
     */
    public function setFullLabel($fullLabel)
    {
        $this->fullLabel = $fullLabel;

        return $this;
    }

    /**
     * Get the value of name
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  self
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get the value of brand
     */
    public function getBrand()
    {
        return $this->brand;
    }

    /**
     * Set the value of brand
     *
     * @return  self
     */
    public function setBrand($brand)
    {
        $this->brand = $brand;

        return $this;
    }

    /**
     * Get the value of iso
     */
    public function getSensibility()
    {
        return $this->sensibility;
    }

    /**
     * Set the value of iso
     *
     * @return  self
     */
    public function setSensibility($sensibility)
    {
        $this->sensibility = $sensibility;

        return $this;
    }

    /**
     * Get the value of format
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * Set the value of format
     *
     * @return  self
     */
    public function setFormat($format)
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get the value of poses
     */
    public function getPoses()
    {
        return $this->poses;
    }

    /**
     * Set the value of poses
     *
     * @return  self
     */
    public function setPoses($poses)
    {
        $this->poses = $poses;

        return $this;
    }

    /**
     * Get the value of url
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set the value of url
     *
     * @return  self
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get the value of price
     */
    public function getPrice()
    {
        return $this->price;
    }

    /**
     * Set the value of price
     *
     * @return  self
     */
    public function setPrice($price)
    {
        $this->price = $price;

        return $this;
    }

    /**
     * Get the value of currency
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * Set the value of currency
     *
     * @return  self
     */
    public function setCurrency($currency)
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * Get the value of quantity
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set the value of quantity
     *
     * @return  self
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get the value of isAvailable
     */
    public function getIsAvailable()
    {
        return $this->isAvailable;
    }

    /**
     * Set the value of isAvailable
     *
     * @return  self
     */
    public function setIsAvailable($isAvailable)
    {
        $this->isAvailable = $isAvailable;

        return $this;
    }

    /**
     * Get the value of spool
     */
    public function getSpool()
    {
        return $this->spool;
    }

    /**
     * Set the value of spool
     *
     * @return  self
     */
    public function setSpool($spool)
    {
        $this->spool = $spool;

        return $this;
    }

    /**
     * Get the value of spoolLength
     */
    public function getSpoolLength()
    {
        return $this->spoolLength;
    }

    /**
     * Set the value of spoolLength
     *
     * @return  self
     */
    public function setSpoolLength($spoolLength)
    {
        $this->spoolLength = $spoolLength;

        return $this;
    }
}
