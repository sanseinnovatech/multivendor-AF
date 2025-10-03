<?php

namespace App\Interfaces;

interface FormRepositoryInterface
{
    public function all();
    public function datatable();
    public function find($id);
    public function findByUnit($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}