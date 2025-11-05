<?php

namespace App\Interfaces;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Kontrak repository untuk entity Unit.
 */
interface UnitRepositoryInterface
{
    /**
     * Ambil semua unit (tanpa pagination).
     *
     * @return Collection<int, Unit>
     */
    public function all(): Collection;

    /**
     * Data ringkas untuk dashboard (sesuaikan di implementasi).
     *
     * @return array<string, mixed>
     */
    public function getDashboard(): array;

    /**
     * Cari 1 unit by id.
     *
     * @param  int|string  $id
     * @return Unit
     */
    public function find(int|string $id): Unit;

    /**
     * Buat unit baru.
     *
     * @param  array<string, mixed>  $data
     * @return Unit
     */
    public function create(array $data): Unit;

    /**
     * Update unit.
     *
     * @param  int|string  $id
     * @param  array<string, mixed>  $data
     * @return Unit
     */
    public function update(int|string $id, array $data): Unit;

    /**
     * Hapus unit.
     *
     * @param  int|string  $id
     * @return bool  True jika sukses
     */
    public function delete(int|string $id): bool;

    /**
     * Query untuk dipakai DataTables (jangan dipanggil ->get()).
     * Harus mengembalikan Builder agar DataTables bisa lanjutkan filter/order/paging.
     *
     * Contoh implementasi:
     * return Unit::with(['unittype','manufacture','location'])->orderByDesc('id');
     *
     * @return Builder
     */
    public function datatable(): Builder;
}
