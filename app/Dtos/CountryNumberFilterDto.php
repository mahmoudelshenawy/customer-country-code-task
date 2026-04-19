<?php

namespace App\Dtos;

class CountryNumberFilterDto
{
    public function __construct(
        public int $rowsPerPage = 10,
        public ?int $country = null,
        public ?int $status = null,
    ) {}
}
