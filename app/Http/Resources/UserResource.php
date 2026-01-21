<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'nim' => $this->nim,
            'email' => $this->email,
            'role' => $this->role,
            'lokasi_kampus_id' => $this->lokasi_kampus_id,
            'fakultas_id' => $this->fakultas_id,
            'prodi_id' => $this->prodi_id,
            'profile_photo_url' => $this->profile_photo ? Storage::url($this->profile_photo) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
