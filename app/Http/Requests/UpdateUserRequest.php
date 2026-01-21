<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdateUserRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'nim' => ['sometimes', 'string', 'unique:users,nim,' . $this->route('id')],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $this->route('id')],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['sometimes', 'in:admin,mahasiswa,dosen'],
            'lokasi_kampus_id' => ['nullable', 'exists:lokasi_kampuses,id'],
            'fakultas_id' => ['nullable', 'exists:fakultas,id'],
            'prodi_id' => ['nullable', 'exists:prodis,id'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
