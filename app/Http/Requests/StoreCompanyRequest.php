<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:256',
            'edrpou' => 'required|string|max:10',
            'address' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Назва компанії обовʼязкова',
            'name.string' => 'Назва компанії повина бути строкою',
            'name.max' => 'Назва компанії не може бути більша за 256 символів',

            'edrpou.required' => 'ЄДРПОУ компанії обовʼязковий',
            'edrpou.string' => 'ЄДРПОУ повинен бути строкою',
            'edrpou.max' => 'ЄДРПОУ повинен бути максимум 10 символів',

            'address.required' => 'Адреса є обовʼязкова',
            'address.string' => 'Адреса повина бути строкою',
        ];
    }
}
