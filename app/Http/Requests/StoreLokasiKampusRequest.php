<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class StoreLokasiKampusRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', 'unique:lokasi_kampuses,nama'],
        ];
    }
}
