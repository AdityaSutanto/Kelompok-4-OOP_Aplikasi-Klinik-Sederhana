<?php

namespace App\Http\Requests\Pasien;

use Illuminate\Foundation\Http\FormRequest;

class StoreJanjiTemuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPasien() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $jam = $this->input('jam');

        if (is_string($jam) && strlen($jam) === 8 && substr_count($jam, ':') === 2) {
            $this->merge([
                'jam' => substr($jam, 0, 5),
            ]);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'dokter_id' => ['required', 'integer', 'exists:dokter,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['required', 'date_format:H:i'],
            'keluhan' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dokter_id.required' => 'Silakan pilih dokter terlebih dahulu.',
            'dokter_id.exists' => 'Dokter yang dipilih tidak ditemukan.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal.date' => 'Format tanggal kunjungan tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal janji temu tidak boleh di masa lalu.',
            'jam.required' => 'Jam kunjungan wajib diisi.',
            'jam.date_format' => 'Format jam kunjungan harus HH:MM (contoh: 09:30).',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'keluhan.max' => 'Keluhan maksimal 1000 karakter.',
        ];
    }
}
