<?php

namespace App\Interfaces;

interface StatusRepositoryInterface
{
    public function all();
    public function datatable();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
