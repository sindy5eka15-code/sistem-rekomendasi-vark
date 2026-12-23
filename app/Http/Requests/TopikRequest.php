<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TopikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route sudah dibatasi untuk admin
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:50', Rule::unique('topiks', 'nama')->ignore($this->route('topik'))],
        ];
    }
}