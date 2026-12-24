<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'max:30', 'unique:buku,isbn'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
            'jumlah_eksemplar' => ['required', 'integer', 'min:0'],
            'bahasa' => ['required', 'string', 'in:id,en,ar'],
            'status' => ['sometimes', 'string', 'in:tersedia,dipinjam,rusak'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'bahasa.required' => 'Kolom bahasa wajib diisi.',
            'bahasa.string' => 'Kolom bahasa harus berupa teks.',
            'bahasa.in' => 'Kolom bahasa hanya boleh bernilai: id, en, atau ar.',
        ];
    }
}
