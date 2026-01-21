<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdateProdiRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'fakultas_id' => ['required', 'exists:fakultas,id'],
        ];
    }
}
