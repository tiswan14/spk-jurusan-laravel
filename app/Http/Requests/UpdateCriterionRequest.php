<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCriterionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $criterionId = $this->criterion->id;

        return [
            'code' => [
                'required',
                'string',
                'max:20',

                Rule::unique('criteria', 'code')
                    ->ignore($criterionId),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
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

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode kriteria wajib diisi',
            'code.max' => 'Kode kriteria maksimal 20 karakter',
            'code.unique' => 'Kode kriteria sudah digunakan',

            'name.required' => 'Nama kriteria wajib diisi',
            'name.max' => 'Nama kriteria maksimal 255 karakter',

            'description.string' => 'Deskripsi harus berupa teks',

            'weight.required' => 'Bobot wajib diisi',
            'weight.numeric' => 'Bobot harus berupa angka',
            'weight.min' => 'Bobot minimal 1',

            'type.required' => 'Tipe kriteria wajib dipilih',
            'type.in' => 'Tipe kriteria tidak valid',
        ];
    }

    /**
     * Custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'code' => 'kode kriteria',
            'name' => 'nama kriteria',
            'description' => 'deskripsi',
            'weight' => 'bobot',
            'type' => 'tipe kriteria',
        ];
    }
}