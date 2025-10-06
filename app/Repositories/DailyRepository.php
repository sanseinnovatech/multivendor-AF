<?php
namespace App\Repositories;

use App\Interfaces\DailyRepositoryInterface;
use App\Models\Daily;

class DailyRepository implements DailyRepositoryInterface
{
    private $daily;

    public function __construct(Daily $daily)
    {
        $this->daily = $daily;
    }

    public function all()
    {
        return $this->daily->orderBy("id", "desc")->get();
    }

    public function datatable(
        ?int $sitesId = null,
        ?int $shiftId = null,
        ?string $date = null
    ) {
        return $this->daily->with(["form"])
            ->when($sitesId, fn($q) => $q->where('location_id', $sitesId))
            ->when($shiftId, fn($q) => $q->where('shift_id', $shiftId))
            ->when($date, fn($q) => $q->whereDate('date', $date))
            ->orderBy("id", "desc");
    }

    public function find($id)
    {
        return $this->daily->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->daily->create($data);
    }

    public function update($id, array $data)
    {
        $location = $this->find($id);
        $location->update($data);
        return $location;
    }

    public function delete($id)
    {
        $daily = $this->daily->find($id);
        return $daily->delete();

    }
}
