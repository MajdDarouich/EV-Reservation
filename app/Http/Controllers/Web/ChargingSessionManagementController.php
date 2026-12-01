<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartChargingRequest;
use App\Http\Requests\StopChargingRequest;
use App\Models\Reservation;
use App\Services\Api\ReservationLifecycleService;
use Illuminate\Http\Request;

class ChargingSessionManagementController extends Controller
{
    public function __construct(protected ReservationLifecycleService $service) {}

    public function index(Request $request)
    {
        $reservations = Reservation::query()
            ->with(['user', 'vehicle', 'connector.charger.station', 'chargingSession.payment.recordedBy'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest('date')
            ->latest('start_time')
            ->paginate(20)
            ->withQueryString();

        return view('content.charging-session-management.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load([
            'user',
            'vehicle',
            'connector.charger.station',
            'chargingSession.payment.recordedBy',
        ]);

        return view('content.charging-session-management.show', compact('reservation'));
    }

    public function start(StartChargingRequest $request, Reservation $reservation)
    {
        $this->service->startCharging($reservation->id);

        return redirect()
            ->route('charging-sessions.index')
            ->with('success', 'Charging session started successfully.');
    }

    public function cancel(Reservation $reservation)
    {
        $this->service->cancelByStaff($reservation->id);

        return redirect()
            ->route('charging-sessions.index')
            ->with('success', 'Reservation cancelled successfully.');
    }

    public function stop(StopChargingRequest $request, Reservation $reservation)
    {
        $this->service->stopCharging($reservation->id, $request->validated('reason'));

        return redirect()
            ->route('charging-sessions.index')
            ->with('success', 'Charging session stopped successfully.');
    }

    public function carLeft(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:wallet,cash'],
        ]);
        $result = $this->service->markCarLeft(
            $reservation->id,
            $data['payment_method'],
            'station_staff',
            (int) $request->user()->id
        );

        if (! $result['paid']) {
            $balance = number_format($result['wallet_balance_cents'] / 100, 2);
            $due = number_format($result['amount_due_cents'] / 100, 2);

            return redirect()->route('charging-sessions.index')->withErrors([
                'payment' => "Car departure recorded, but the wallet has \${$balance} and \${$due} is due. Select cash if staff received it, or recharge the wallet and retry.",
            ]);
        }

        $message = $result['already_paid']
            ? 'This charging session was already paid.'
            : ($data['payment_method'] === 'cash'
                ? 'Car departure recorded and cash payment received by staff.'
                : 'Car departure recorded and charging cost deducted from the wallet.');

        return redirect()->route('charging-sessions.index')->with('success', $message);
    }
}
