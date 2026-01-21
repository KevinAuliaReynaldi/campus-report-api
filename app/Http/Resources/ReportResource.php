<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'kategori' => $this->kategori,
            'deskripsi' => $this->deskripsi,
            'foto_url' => $this->foto ? Storage::url($this->foto) : null,
            'status' => $this->status,
            'notes_balasan' => $this->notes_balasan,
            'lokasi_kampus_id' => $this->lokasi_kampus_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
