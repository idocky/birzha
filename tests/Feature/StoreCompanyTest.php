<?php

use App\Enums\CompanyRequestStatus;
use App\Models\Company;

it('store new company info', function () {
    $data = Company::factory()->make();
    $response = $this->post('/api/company', $data->toArray());

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'status', 'company_id', 'version',
    ]);
    expect($response->json()['status'])->toBe(CompanyRequestStatus::CREATED->value)
        ->and($response->json()['version'])->toBe(1);
});

it('update existing company info', function () {
    $this->seed('CompanySeeder');

    $company = Company::first();
    $newCompanyData = [
        'edrpou' => $company->edrpou,
        'name' => 'Test Company',
        'address' => 'Test Address',
    ];
    $lastVersion = $company->latestVersion();

    $response = $this->post('/api/company', $newCompanyData);

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'status', 'company_id', 'version',
    ]);
    $responseBody = $response->json();
    expect($responseBody['status'])->toBe(CompanyRequestStatus::UPDATED->value)
        ->and($responseBody['version'])->toBe($lastVersion + 1);
});

it('informate about duplicate', function () {
    $this->seed('CompanySeeder');

    $company = Company::first();

    $response = $this->post('/api/company', $company->toArray());

    $response->assertStatus(200);
    $responseBody = $response->json();
    expect($responseBody['status'])->toBe(CompanyRequestStatus::DUPLICATE->value);
});
