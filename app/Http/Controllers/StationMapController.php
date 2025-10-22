<?php

namespace App\Http\Controllers;

use App\Http\Requests\StationMapRequest;
use App\Services\StationMapService;

class StationMapController extends Controller
{
    protected StationMapService $stationMapService;

    public function __construct(StationMapService $stationMapService)
    {
        $this->stationMapService = $stationMapService;
    }

    public function index(StationMapRequest $request)
    {
        $data = $request->validated();

        $stations = $this->stationMapService->getStationsInBounds(
            $data['fuel_id'],
            $data['bounds'],
            $data['zoom']
        );

        return response()->json(['data' => $stations]);
    }
}
