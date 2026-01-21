<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\FakultasRepositoryInterface;

class FakultasRepository implements FakultasRepositoryInterface
{
    public function getAll()
    {
        return \App\Models\Fakultas::with('lokasiKampus')->get();
    }

    public function findById($id)
    {
        return \App\Models\Fakultas::with('lokasiKampus')->find($id);
    }

    public function create(array $data)
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = implode(', ', array_fill(0, count($keys), '?'));
        
        DB::insert("INSERT INTO fakultas ($fields) VALUES ($placeholders)", array_values($data));
        
        $id = DB::getPdo()->lastInsertId();
        return $this->findById($id);
    }

    public function update($id, array $data)
    {
        $data['updated_at'] = now();
        
        $sets = [];
        $bindings = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
            $bindings[] = $value;
        }
        $bindings[] = $id;
        $setStr = implode(', ', $sets);
        
        DB::update("UPDATE fakultas SET $setStr WHERE id = ?", $bindings);
        
        return $this->findById($id);
    }

    public function delete($id)
    {
        return DB::delete('DELETE FROM fakultas WHERE id = ?', [$id]);
    }
}
