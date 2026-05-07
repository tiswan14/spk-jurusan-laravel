<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCriterionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'unique:criteria,code',
            ],

            'name' => [
                'required',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'weight' => [
                'required',
                'numeric',
                'min:1',
            ],

            'type' => [
                'required',
                'in:benefit,cost',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode kriteria sudah digunakan',

            'weight.numeric' => 'Bobot harus berupa angka',

            'weight.min' => 'Bobot minimal 1',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode kriteria',
            'name' => 'nama kriteria',
            'weight' => 'bobot',
            'type' => 'tipe kriteria',
        ];
    }
}