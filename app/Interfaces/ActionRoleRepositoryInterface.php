<?php

namespace App\Interfaces;

interface ActionRoleRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function where(string $column, mixed $value);
    public function deleteByRoleId(string $roleId);
}
