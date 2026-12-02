<?php

namespace App\Http\Controllers\dashboard;

use App\Enums\ChargingStatus;
use App\Enums\ChargerStatus;
use App\Enums\ReservationStatus;
use App\Enums\StationStatus;
use App\Http\Controllers\Controller;
use App\Models\Charger;
use App\Models\ChargingSession;
use App\Models\ChargingSessionPayment;
use App\Models\Reservation;
use App\Models\Station;

class Analytics extends Controller
{
    public function index()
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        $reservationStatusCounts = Reservation::query()
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $monthlyReservations = collect(range(5, 0))
            ->map(function (int $monthsAgo) use ($now) {
                $month = $now->copy()->startOfMonth()->subMonths($monthsAgo);

                return [
                    'label' => $month->format('M'),
                    'count' => Reservation::query()
                        ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])
                        ->count(),
                ];
            });

        $reservationStatusBreakdown = collect(ReservationStatus::cases())
            ->map(fn (ReservationStatus $status) => [
                'label' => $status->value,
                'count' => (int) $reservationStatusCounts->get($status->value, 0),
            ]);

        return view('content.dashboard.dashboards-analytics', [
            'stationCount' => Station::query()->count(),
            'activeStationCount' => Station::query()
                ->where('status', StationStatus::ACTIVE->value)
                ->count(),
            'chargerCount' => Charger::query()->count(),
            'availableChargerCount' => Charger::query()
                ->where('status', ChargerStatus::AVAILABLE->value)
                ->count(),
            'outOfServiceChargerCount' => Charger::query()
                ->where('status', ChargerStatus::OUT_OF_SERVICE->value)
                ->count(),
            'reservationCount' => Reservation::query()->count(),
            'monthlyReservationCount' => Reservation::query()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count(),
            'monthlyRevenueCents' => ChargingSessionPayment::query()
                ->whereBetween('paid_at', [$monthStart, $monthEnd])
                ->sum('amount_cents'),
            'totalRevenueCents' => ChargingSessionPayment::query()->sum('amount_cents'),
            'activeSessionCount' => ChargingSession::query()
                ->where('charging_status', ChargingStatus::IN_PROGRESS->value)
                ->count(),
            'completedSessionCount' => ChargingSession::query()
                ->where('charging_status', ChargingStatus::COMPLETED->value)
                ->count(),
            'energyDeliveredKwh' => (float) ChargingSession::query()->sum('energy_delivered_kWh'),
            'monthlyReservations' => $monthlyReservations,
            'reservationStatusBreakdown' => $reservationStatusBreakdown,
        ]);
    }
}
