<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MateriRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // route sudah dibatasi untuk admin
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul'        => ['required', 'string', 'max:255'],
            'deskripsi'    => ['required', 'string'],
            'gaya_belajar' => ['required', 'in:Visual,Aural,Read/Write,Kinesthetic'],
            'link_materi'  => ['nullable', 'url', 'max:255'],
            'format'       => ['required', 'in:video,pdf,infografis'],
            'tingkat'      => ['required', 'in:pemula,menengah,lanjut'],
            'topik'        => ['required', 'exists:topiks,nama'],
        ];
    }
}