<?php

namespace App\Interfaces\ApiInterface;

interface AuthRepositoryInterface
{
    public function login($email);
    public function updatePassword($userId, $oldPassword, $newPassword);
}
