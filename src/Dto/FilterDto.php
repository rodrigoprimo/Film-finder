<?php

namespace App\Dto;

class FilterDto
{
    public ?string $q = null;

    public ?bool $isAvailable = null;

    public ?string $sensibility = null;

    public ?string $format;

    public ?string $brand = null;

}
