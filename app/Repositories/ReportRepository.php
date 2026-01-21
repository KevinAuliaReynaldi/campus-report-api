<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\ReportRepositoryInterface;

class ReportRepository implements ReportRepositoryInterface
{
    /**
     * SUPER ADMIN
     */
    public function getAll()
    {
        return DB::select("
            SELECT reports.*
            FROM reports
            ORDER BY reports.created_at DESC
        ");
    }

    /**
     * MAHASISWA
     */
    public function getByUser(int $userId)
    {
        return DB::select("
            SELECT reports.*
            FROM reports
            WHERE reports.user_id = ?
            ORDER BY reports.created_at DESC
        ", [$userId]);
    }

    /**
     * ADMIN PRODI
     */
    public function getByProdi(int $prodiId)
    {
        return DB::select("
            SELECT reports.*
            FROM reports
            INNER JOIN users ON users.id = reports.user_id
            WHERE users.prodi_id = ?
            ORDER BY reports.created_at DESC
        ", [$prodiId]);
    }

    public function findById($id)
    {
        $result = DB::select("
            SELECT reports.*
            FROM reports
            WHERE reports.id = ?
            LIMIT 1
        ", [$id]);

        return $result ? $result[0] : null;
    }

    public function create(array $data)
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = implode(', ', array_fill(0, count($keys), '?'));

        DB::insert(
            "INSERT INTO reports ($fields) VALUES ($placeholders)",
            array_values($data)
        );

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

        DB::update("
            UPDATE reports
            SET $setStr
            WHERE id = ?
        ", $bindings);

        return $this->findById($id);
    }

    public function delete($id)
    {
        return DB::delete("
            DELETE FROM reports
            WHERE id = ?
        ", [$id]);
    }
}
