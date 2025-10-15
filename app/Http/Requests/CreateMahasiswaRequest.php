<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMahasiswaRequest extends FormRequest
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
        return [
            'nama'=>'required|string',
            'nim'=>'required|string',
            'email'=>'required|string',
            'tempat_lahir'=>'required|string',
            'tanggal_lahir'=>'required',
            'angkatan'=>'required',
            'jurusan'=>'required'
        ];
    }
}
