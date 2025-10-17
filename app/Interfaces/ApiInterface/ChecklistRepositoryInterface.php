<?php

namespace App\Interfaces\ApiInterface;

interface ChecklistRepositoryInterface
{
    public function getFormsWithUncheckedUnits();
    public function getFormDetail($formId, $unitId, $shiftId);
    public function getShift();
    public function getUnit($id);
    public function getHistory($userId = null, $isAdmin = false, $shiftId = null, $sitesId = null, $date = null);
    public function createDailyWithDetails($data);
    public function deleteDailyWithDetails($id);
}
