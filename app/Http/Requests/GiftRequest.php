<?php

namespace App\Http\Requests;

use App\Models\Gift;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GiftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => is_string($this->category) ? trim($this->category) : $this->category,
            'detail' => is_string($this->detail) ? trim($this->detail) : $this->detail,
            'brand' => is_string($this->brand) && trim($this->brand) !== '' ? trim($this->brand) : null,
            'notes_link' => is_string($this->notes_link) && trim($this->notes_link) !== '' ? trim($this->notes_link) : null,
            'budget' => $this->normalizeAmount($this->budget, 0),
            'realisasi' => $this->normalizeAmount($this->realisasi, null),
        ]);
    }

    public function rules(): array
    {
        return [
            'category' => ['required', 'string', 'max:100', Rule::in(Gift::CATEGORIES)],
            'detail' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(Gift::STATUSES)],
            'brand' => ['nullable', 'string', 'max:150'],
            'budget' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'realisasi' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'notes_link' => ['nullable', 'string', 'max:2000'],
            'is_checked' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.required' => 'Kategori barang wajib dipilih.',
            'category.in' => 'Kategori barang yang dipilih tidak valid.',
            'category.max' => 'Kategori maksimal 100 karakter.',
            'detail.required' => 'Detail barang wajib diisi.',
            'detail.max' => 'Detail barang maksimal 255 karakter.',
            'status.required' => 'Status barang wajib dipilih.',
            'status.in' => 'Status barang yang dipilih tidak valid.',
            'brand.max' => 'Nama brand maksimal 150 karakter.',
            'budget.required' => 'Budget wajib diisi.',
            'budget.integer' => 'Budget harus berupa angka bulat.',
            'budget.min' => 'Budget tidak boleh bernilai negatif.',
            'realisasi.integer' => 'Realisasi harus berupa angka bulat.',
            'realisasi.min' => 'Realisasi tidak boleh bernilai negatif.',
            'notes_link.max' => 'Keterangan/Link maksimal 2000 karakter.',
        ];
    }

    private function normalizeAmount(mixed $value, ?int $default): mixed
    {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_string($value)) {
            $cleaned = str_replace(['.', ',', ' '], '', trim($value));

            if ($cleaned === '') {
                return $default;
            }

            if (ctype_digit($cleaned)) {
                return (int) $cleaned;
            }
        }

        return $value;
    }
}
