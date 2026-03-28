<?php

use App\Models\Company;
use Database\Seeders\CompanySeeder;

it('get all company versions', function () {
    $this->seed(CompanySeeder::class);

    $company = Company::first();

    $response = $this->get("api/company/{$company->edrpou}/versions");

    $response->assertStatus(200);
    $response->assertJsonStructure(['data' => ['name', 'edrpou', 'address', 'versions']]);
});
