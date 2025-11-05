<?php

namespace App\Interfaces;

interface TypeunitRepositoryInterface
{
    /** Untuk listing non-DataTables (opsional) */
    public function all();

    /** Untuk DataTables (kembalikan Eloquent Builder/Query Builder) */
    public function datatable();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}
