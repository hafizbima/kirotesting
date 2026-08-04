<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'score_a'     => ['required', 'integer', 'min:0'],
            'score_b'     => ['required', 'integer', 'min:0'],
            'referee_id'  => ['nullable', 'exists:users,id'],
            'status'      => ['sometimes', 'in:scheduled,ongoing,finished'],
        ];
    }

    public function messages(): array
    {
        return [
            'score_a.required' => 'Skor A wajib diisi.',
            'score_a.integer'  => 'Skor A harus berupa angka.',
            'score_a.min'      => 'Skor A tidak boleh negatif.',
            'score_b.required' => 'Skor B wajib diisi.',
            'score_b.integer'  => 'Skor B harus berupa angka.',
            'score_b.min'      => 'Skor B tidak boleh negatif.',
        ];
    }
}
