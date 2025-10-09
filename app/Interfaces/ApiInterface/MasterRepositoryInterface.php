<?php

namespace App\Interfaces\ApiInterface;

interface MasterRepositoryInterface
{
    public function getAllUser();
    public function getAllUnit();
    public function getAllForm();
    public function getAllAproval();
    public function updateApproveStatus($id, $approve);
}
