<?php

namespace App\Repositories\Interfaces;

interface ReportRepositoryInterface
{
    public function getAll();
    public function getByUser(int $userId);
    public function getByProdi(int $prodiId);
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
