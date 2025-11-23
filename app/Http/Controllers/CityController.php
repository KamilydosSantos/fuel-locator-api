<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitySearchRequest;
use App\Services\CityService;

class CityController extends Controller
{
    protected CityService $cityService;

    public function __construct(CityService $cityService)
    {
        $this->cityService = $cityService;
    }

    public function index(CitySearchRequest $request)
    {
        $query = $request->validated()['q'];
        $cities = $this->cityService->searchCities($query);

        return response()->json([
            'data' => $cities,
        ]);
    }
}
