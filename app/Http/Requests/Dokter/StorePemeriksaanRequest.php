<?php

namespace App\Http\Requests\Dokter;

use Illuminate\Foundation\Http\FormRequest;

class StorePemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isDokter() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'diagnosa' => ['required', 'string', 'max:2000'],
            'tindakan' => ['required', 'string', 'max:2000'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'obat_items' => ['nullable', 'array'],
            'obat_items.*.obat_id' => ['nullable', 'integer', 'exists:obat,id', 'required_with:obat_items.*.dosis,obat_items.*.jumlah,obat_items.*.aturan_pakai'],
            'obat_items.*.dosis' => ['nullable', 'string', 'max:100', 'required_with:obat_items.*.obat_id'],
            'obat_items.*.jumlah' => ['nullable', 'integer', 'min:1', 'required_with:obat_items.*.obat_id'],
            'obat_items.*.aturan_pakai' => ['nullable', 'string', 'max:191', 'required_with:obat_items.*.obat_id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'diagnosa.required' => 'Diagnosa wajib diisi.',
            'tindakan.required' => 'Tindakan medis wajib diisi.',
            'obat_items.*.obat_id.exists' => 'Obat yang dipilih tidak valid.',
            'obat_items.*.obat_id.required_with' => 'Pilih nama obat pada baris resep.',
            'obat_items.*.dosis.required_with' => 'Dosis obat wajib diisi.',
            'obat_items.*.jumlah.required_with' => 'Jumlah obat wajib diisi.',
            'obat_items.*.jumlah.min' => 'Jumlah obat minimal 1.',
            'obat_items.*.aturan_pakai.required_with' => 'Aturan pakai obat wajib diisi.',
        ];
    }
}
