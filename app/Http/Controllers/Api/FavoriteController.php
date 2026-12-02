<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Charger;
use App\Models\Station;
use App\Services\StationLookupService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FavoriteController extends Controller
{
    public function __construct(private StationLookupService $stationLookup) {}

    public function index(Request $request)
    {
        $stations = $request->user()
            ->favoriteStations()
            ->orderBy('stations.name')
            ->get(['stations.name', 'stations.city', 'stations.country'])
            ->map(fn (Station $station): array => [
                'name' => $station->name,
                'city' => $station->city,
                'country' => $station->country,
            ]);

        $chargers = $request->user()
            ->favoriteChargers()
            ->with('station:id,name')
            ->orderBy('chargers.serial_number')
            ->get(['chargers.station_id', 'chargers.model', 'chargers.serial_number'])
            ->map(fn (Charger $charger): array => [
                'station_name' => $charger->station?->name,
                'charger_name' => $charger->serial_number,
                'model' => $charger->model,
            ]);

        return response()->json([
            'stations' => $stations,
            'chargers' => $chargers,
        ]);
    }

    public function storeStation(Request $request)
    {
        $validated = $request->validate([
            'station_name' => ['required', 'string', 'max:255'],
        ]);

        $station = $this->stationLookup->findUniqueByName($validated['station_name']);
        $attached = $request->user()->favoriteStations()->syncWithoutDetaching([$station->id])['attached'];

        return response()->json([
            'status' => 'ok',
            'favorited' => true,
            'already_favorited' => $attached === [],
            'station_name' => $station->name,
        ]);
    }

    public function removeStation(Request $request)
    {
        $validated = $request->validate([
            'station_name' => ['required', 'string', 'max:255'],
        ]);

        $station = $this->stationLookup->findUniqueByName($validated['station_name']);
        $removed = $request->user()->favoriteStations()->detach($station->id) > 0;

        return response()->json([
            'status' => 'ok',
            'removed' => $removed,
            'station_name' => $station->name,
        ]);
    }

    public function storeCharger(Request $request)
    {
        [$station, $charger] = $this->chargerFromNames($request);
        $attached = $request->user()->favoriteChargers()->syncWithoutDetaching([$charger->id])['attached'];

        return response()->json([
            'status' => 'ok',
            'favorited' => true,
            'already_favorited' => $attached === [],
            'station_name' => $station->name,
            'charger_name' => $charger->serial_number,
        ]);
    }

    public function removeCharger(Request $request)
    {
        [$station, $charger] = $this->chargerFromNames($request);
        $removed = $request->user()->favoriteChargers()->detach($charger->id) > 0;

        return response()->json([
            'status' => 'ok',
            'removed' => $removed,
            'station_name' => $station->name,
            'charger_name' => $charger->serial_number,
        ]);
    }

    private function chargerFromNames(Request $request): array
    {
        $validated = $request->validate([
            'station_name' => ['required', 'string', 'max:255'],
            'charger_name' => ['required', 'string', 'max:255'],
        ]);

        $station = $this->stationLookup->findUniqueByName($validated['station_name']);
        $chargers = Charger::query()
            ->where('station_id', $station->id)
            ->where('serial_number', $validated['charger_name'])
            ->get();

        if ($chargers->count() !== 1) {
            throw ValidationException::withMessages([
                'charger_name' => $chargers->isEmpty()
                    ? 'No charger with that serial number belongs to the selected station.'
                    : 'The charger serial number is ambiguous for the selected station.',
            ]);
        }

        return [$station, $chargers->first()];
    }
}
