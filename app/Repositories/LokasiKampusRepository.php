<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\LokasiKampusRepositoryInterface;

class LokasiKampusRepository implements LokasiKampusRepositoryInterface
{
    public function getAll()
    {
        return DB::select('SELECT * FROM lokasi_kampuses');
    }

    public function findById($id)
    {
        $result = DB::select('SELECT * FROM lokasi_kampuses WHERE id = ?', [$id]);
        return $result ? $result[0] : null;
    }

    public function create(array $data)
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = implode(', ', array_fill(0, count($keys), '?'));
        
        DB::insert("INSERT INTO lokasi_kampuses ($fields) VALUES ($placeholders)", array_values($data));
        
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
        
        DB::update("UPDATE lokasi_kampuses SET $setStr WHERE id = ?", $bindings);
        
        return $this->findById($id);
    }

    public function delete($id)
    {
        return DB::delete('DELETE FROM lokasi_kampuses WHERE id = ?', [$id]);
    }
}
