<?php

namespace App\Http\Controllers;

use App\Services\FuelService;

class FuelController extends Controller
{
    protected $fuelService;

    public function __construct(FuelService $fuelService)
    {
        $this->fuelService = $fuelService;
    }

    public function index()
    {
        $fuels = $this->fuelService->getAllFuels();

        return response()->json([
            'data' => $fuels,
        ]);
    }
}
