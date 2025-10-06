<?php
namespace App\Repositories\ApiRpositories;

use App\Interfaces\ApiInterface\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository implements AuthRepositoryInterface
{
    private $model;

    public function __construct(User $user)
    {
        $this->model = $user;
    }

    public function login($email)
    {
        return $this->model->where('email', $email)->orWhere('username', $email)->first();
    }
}
