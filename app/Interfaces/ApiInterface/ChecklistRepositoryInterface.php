<?php

namespace App\Interfaces\ApiInterface;

interface ChecklistRepositoryInterface 
{
    public function getFormsWithUncheckedUnits();
    public function getFormDetail($formId);
}