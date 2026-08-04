<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'year'         => ['required', 'integer', 'min:2000', 'max:2100'],
            'point_target' => ['required', 'integer', 'min:10'],
            'status'       => ['required', 'in:draft,ongoing,finished'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Nama turnamen wajib diisi.',
            'year.required'         => 'Tahun turnamen wajib diisi.',
            'year.integer'          => 'Tahun harus berupa angka.',
            'point_target.required' => 'Target poin wajib diisi.',
            'point_target.min'      => 'Target poin minimal 10.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ];
    }
}
