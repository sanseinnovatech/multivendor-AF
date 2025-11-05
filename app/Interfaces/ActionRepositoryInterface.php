<?php
namespace App\Interfaces;

interface ActionRepositoryInterface
{
    public function all();
    public function datatable();           // <— tambahkan
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
