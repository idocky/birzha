<?php

namespace App\Http\Controllers;

use App\Dtos\CompanyData;
use App\Enums\CompanyRequestStatus;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    /**
     * По правильному я бы бизнес логику вынес из контроллера в сервис, но в тз сказано "Реалізація логіки в контролері"
     */
    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();

        $responseData = DB::transaction(function () use ($data) {
            if ($company = Company::where('edrpou', $data['edrpou'])->lockForUpdate()->first()) {
                $currentCompanyData = CompanyData::from($company->toArray());
                $newCompanyData = CompanyData::from($data);
                if ($currentCompanyData->equals($newCompanyData)) {
                    return [
                        'status' => CompanyRequestStatus::DUPLICATE->value,
                        'company_id' => $company->id,
                    ];
                } else {
                    $company->fill($newCompanyData->toArray());

                    $version = $company->saveVersion($newCompanyData->toArray());
                    $company->save();

                    return [
                        'status' => CompanyRequestStatus::UPDATED->value,
                        'company_id' => $company->id,
                        'version' => $version,
                    ];
                }
            } else {
                $companyData = CompanyData::from($data)->toArray();
                $company = Company::create($companyData);
                $version = $company->saveVersion($companyData);

                return [
                    'status' => CompanyRequestStatus::CREATED->value,
                    'company_id' => $company->id,
                    'version' => $version,
                ];
            }
        });

        return response()->json($responseData);
    }

    public function versions(Company $company)
    {
        return new CompanyResource($company);
    }
}
