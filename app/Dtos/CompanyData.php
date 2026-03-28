<?php

namespace App\Dtos;

use Spatie\LaravelData\Data;

class CompanyData extends Data
{
    public function __construct(
        public string $name,
        public string $edrpou,
        public string $address,
    ) {}

    public function equals(self $other): bool
    {
        return $this->name === $other->name
            && $this->edrpou === $other->edrpou
            && $this->address === $other->address;
    }
}
