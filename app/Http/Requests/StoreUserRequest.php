<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class StoreUserRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'unique:users,nim'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,mahasiswa,dosen'], // Adjust roles as needed
            'lokasi_kampus_id' => ['nullable', 'exists:lokasi_kampuses,id'],
            'fakultas_id' => ['nullable', 'exists:fakultas,id'],
            'prodi_id' => ['nullable', 'exists:prodis,id'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
