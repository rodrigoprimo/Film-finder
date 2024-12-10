<?php

namespace App\Model;

class FilterModel
{
    /**
     * @var string|null
     */
    public ?string $q = null;

    /**
     * @var bool|null
     */
    public ?bool $isAvailable = null;

    /**
     * @var string|null
     */
    public ?string $sensibility = null;

    /**
     * @var string|null
     */
    public ?string $format;

    /**
     * @var string|null
     */
    public ?string $brand = null;

    /**
     * @var string|null
     */
    public ?string $page;

    /**
     * @var string|null
     */
    public ?string $sort;

    /**
     * @var string|null
     */
    public ?string $direction;

    /**
     * @var string|null
     */
    public ?string $poses;

    /**
     * @var string|null
     */
    public ?string $reference;

    /**
     * @var boolean
     */
    public bool $hasSeller = false;
}
