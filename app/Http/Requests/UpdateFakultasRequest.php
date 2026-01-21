<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdateFakultasRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255', 'unique:fakultas,nama,' . $this->route('id')],
        ];
    }
}
