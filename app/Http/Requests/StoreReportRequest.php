<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class StoreReportRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'kategori'  => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'foto'      => ['nullable', 'image', 'max:2048'],
            
        ];
    }
}
