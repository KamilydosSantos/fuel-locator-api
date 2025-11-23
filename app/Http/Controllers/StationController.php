<?php

namespace App\Http\Controllers;

use App\Http\Requests\StationMapRequest;
use App\Services\StationService;

class StationController extends Controller
{
    protected StationService $stationService;

    public function __construct(StationService $stationService)
    {
        $this->stationService = $stationService;
    }

    public function index(StationMapRequest $request)
    {
        $data = $request->validated();

        $stations = $this->stationService->getStationsByRadius(
            $data['fuel_id'],
            $data['lat'],
            $data['lng'],
            $data['radius']
        );

        return response()->json(['data' => $stations]);
    }

    public function show(int $id)
    {
        try {
            $station = $this->stationService->getStationById($id);

            return response()->json([
                'data' => $station,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], $e->getCode() ?: 404);
        }
    }
}
