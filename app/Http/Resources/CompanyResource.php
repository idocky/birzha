<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $name
 * @property mixed $edrpou
 * @property mixed $address
 */
class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'edrpou' => $this->edrpou,
            'address' => $this->address,
            'versions' => CompanyVersionResource::collection($this->versions),
        ];
    }
}
