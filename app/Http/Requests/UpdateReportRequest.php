<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdateReportRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['sometimes', 'exists:users,id'],
            'kategori' => ['sometimes', 'string', 'max:255'],
            'deskripsi' => ['sometimes', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'status' => ['sometimes', 'in:pending,proses,selesai,ditolak'],
            'notes_balasan' => ['nullable', 'string'],
            'lokasi_kampus_id' => ['sometimes', 'exists:lokasi_kampuses,id'],
        ];
    }
}
