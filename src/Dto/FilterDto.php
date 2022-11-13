<?php

namespace App\Dto;

class FilterDto
{
    public ?string $q = null;

    public ?string $isAvailable = null;

    public ?string $sensibility = null;

    public ?string $format;

    public ?string $brand = null;

    public ?string $page;

    public ?string $sort;

    public ?string $direction;

}
