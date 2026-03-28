<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyVersion;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::factory(100)->create()->each(function (Company $company) {
            for ($i = 0; $i < 10; $i++) {
                CompanyVersion::factory()->create([
                    'versionable_id' => $company->id,
                ]);
            }
        });
    }
}
