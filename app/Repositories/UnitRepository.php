<?php

namespace App\Repositories;

use App\Interfaces\UnitRepositoryInterface;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
// Jika PermissionHelper adalah class/helper yang di-alias kan di composer.json,
// biarkan seperti ini; kalau class-nya ada di namespace tertentu, ganti accordingly.
use PermissionHelper;

class UnitRepository implements UnitRepositoryInterface
{
    /** @var \App\Models\Unit */
    protected Unit $model;

    public function __construct(Unit $unit)
    {
        $this->model = $unit;
    }

    /**
     * Ambil semua unit (tanpa pagination)
     */
    public function all(): Collection
    {
        $user = auth()->user();

        $query = $this->model
            ->with(['unittype', 'manufacture', 'location'])
            ->whereHas('location', fn ($q) => $q->whereNull('deleted_at'));

        if (!PermissionHelper::hasAllAccess() && $user) {
            $query->where('location_id', $user->location_id);
        }

        return $query
            ->filterByRole()                // scope di model Unit: scopeFilterByRole
            ->orderBy('location_id', 'asc')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Data untuk dashboard (kembalikan array agar match interface)
     */
    public function getDashboard(): array
    {
        $unitStats = DB::table('unit as e')
            ->join('type_units as t', 'e.type_id', '=', 't.id')
            ->select('t.name as type_name', DB::raw('COUNT(e.id) as total_unit'))
            ->groupBy('t.id', 't.name')
            ->orderByDesc('total_unit')
            ->get();

        return $unitStats->toArray();
    }

    /**
     * Query untuk DataTables Monthly (kembalikan Builder, bukan Collection)
     */
    public function datatableMonthly(): Builder
    {
        $user = auth()->user();

        $base = $this->model->newQuery();

        // Default order ketika DataTables tidak kirim kolom order:
        $base->when(
            empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex',
            fn (Builder $q) => $q->orderBy('units.id', 'desc')
        );

        if (!PermissionHelper::hasAllAccess() && $user) {
            $base->where('location_id', $user->location_id);
        }

        return $base;
    }

    public function find(int|string $id): Unit
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Unit
    {
        return $this->model->create($data);
    }

    public function update(int|string $id, array $data): Unit
    {
        $unit = $this->find($id);
        $unit->update($data);
        return $unit;
    }

    public function delete(int|string $id): bool
    {
        $unit = $this->find($id);
        return (bool) $unit->delete();
    }

    /**
     * Query untuk dipakai Yajra DataTables pada halaman Unit
     * (return Builder agar Yajra bisa apply filter/order/paging).
     */
    public function datatable(): Builder
    {
        $user = auth()->user();

        $query = $this->model
            ->with(['unittype', 'manufacture', 'location'])
            ->whereHas('location', fn ($q) => $q->whereNull('deleted_at'))
            ->when(
                empty(request('order')) || (request('order')[0]['name'] ?? 'DT_RowIndex') === 'DT_RowIndex',
                fn (Builder $q) => $q->orderBy('units.id', 'desc')
            );

        if (!PermissionHelper::hasAllAccess() && $user) {
            $query->where('location_id', $user->location_id);
        }

        // scopeFilterByRole di model dipanggil sebagai filterByRole()
        return $query->filterByRole();
    }
}
