<?php

namespace App\Http\Controllers;

use App\Interfaces\LocationRepositoryInterface;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    private $sparepart;
    private $location;

    public function __construct(
        LocationRepositoryInterface $location
    ) {
        $this->location = $location;
    }


}
