<?php

namespace App\Services;

use App\Models\Station;
use Illuminate\Validation\ValidationException;

class StationLookupService
{
    public function findUniqueByName(string $name): Station
    {
        $stations = Station::query()->where('name', $name)->get();

        if ($stations->count() !== 1) {
            throw ValidationException::withMessages([
                'station_name' => $stations->isEmpty()
                    ? 'No station has that name.'
                    : 'The station name is ambiguous; contact support to resolve it.',
            ]);
        }

        return $stations->first();
    }
}
