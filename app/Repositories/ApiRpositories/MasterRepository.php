<?php
namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\MasterRepositoryInterface;
use App\Models\Unit;
use App\Models\User;

class MasterRepository implements MasterRepositoryInterface
{
    private $user;
    private $unit;

    public function __construct(User $user, Unit $unit)
    {
        $this->user = $user;
        $this->unit = $unit;
    }

    public function getAllUser()
    {
        return $this->user
            ->select('id', 'name', 'email', 'role_id') 
            ->with(['role']) 
            ->get()
            ->map(function ($user) {
                return [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->role->role, 
                ];
            });
    }

    public function getAllUnit()
    {
        return $this->unit
            ->select('id', 'unit_code', 'unit_type', 'production_year', 'serial_number_unit', 'serial_number_chassis', 'hours_meter') 
            ->with(['location', 'unittype', 'manufacture']) 
            ->get()
            ->map(function ($user) {
                return [
                    'id'    => $user->id,
                    'unit_code'  => $user->unit_code,
                    'location' => $user->location->name,
                    'type_unit' => $user->unittype->name,
                    'manufacture' => $user->manufacture->name,
                    'unit_type' => $user->unit_type,
                    'production_year' => $user->production_year,
                    'serial_number_unit' => $user->serial_number_unit,
                    'serial_number_chassis' => $user->serial_number_chassis,
                    'hours_meter' => $user->hours_meter,
                ];
            });
    }
}
