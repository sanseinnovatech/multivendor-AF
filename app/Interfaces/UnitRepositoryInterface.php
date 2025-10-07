<?php

namespace App\Interfaces;

interface UnitRepositoryInterface
{
    public function all();
    public function getDashboard();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function datatable();
}