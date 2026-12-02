<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SupportTicketReplyResource;
use App\Http\Resources\SupportTicketResource;
use App\Models\ChargingSession;
use App\Models\SupportTicket;
use App\Services\StationLookupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SupportTicketController extends Controller
{
    public function __construct(private StationLookupService $stationLookup) {}

    public function index(Request $request)
    {
        $tickets = $request->user()
            ->supportTickets()
            ->with(['station', 'charger', 'assignedStaff', 'replies.user'])
            ->latest()
            ->paginate(20);

        return SupportTicketResource::collection($tickets);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in(SupportTicket::CATEGORIES)],
            'description' => ['required', 'string', 'min:5', 'max:5000'],
            'station_name' => ['nullable', 'string', 'max:255'],
            'charging_session_id' => ['nullable', 'integer', 'exists:charging_sessions,id'],
        ]);

        $station = null;
        if (isset($validated['station_name'])) {
            $station = $this->stationLookup->findUniqueByName($validated['station_name']);
        }

        $session = isset($validated['charging_session_id'])
            ? ChargingSession::query()
                ->with('reservation.connector.charger.station')
                ->findOrFail($validated['charging_session_id'])
            : null;

        if ($session && $session->reservation?->user_id !== $request->user()->id) {
            throw ValidationException::withMessages([
                'charging_session_id' => 'The selected charging session does not belong to your account.',
            ]);
        }

        $sessionCharger = $session?->reservation?->connector?->charger;
        $sessionStation = $session?->reservation?->connector?->charger?->station;
        if ($station && $sessionStation && $station->id !== $sessionStation->id) {
            throw ValidationException::withMessages([
                'station_name' => 'The selected station does not match the charging session.',
            ]);
        }

        $ticket = DB::transaction(fn () => SupportTicket::create([
            'user_id' => $request->user()->id,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'station_id' => $station?->id ?? $sessionStation?->id,
            'charger_id' => $sessionCharger?->id,
            'charging_session_id' => $session?->id,
        ]));

        return (new SupportTicketResource(
            $ticket->load(['station', 'charger', 'assignedStaff', 'replies.user'])
        ))->response()->setStatusCode(201);
    }

    public function show(Request $request, SupportTicket $supportTicket)
    {
        abort_unless($supportTicket->user_id === $request->user()->id, 404);

        return new SupportTicketResource(
            $supportTicket->load(['station', 'charger', 'assignedStaff', 'replies.user'])
        );
    }

    public function reply(Request $request, SupportTicket $supportTicket)
    {
        abort_unless($supportTicket->user_id === $request->user()->id, 404);

        if ($supportTicket->status === 'Closed') {
            throw ValidationException::withMessages([
                'ticket' => 'Closed tickets cannot receive new replies.',
            ]);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $reply = $supportTicket->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return (new SupportTicketReplyResource($reply->load('user')))
            ->response()
            ->setStatusCode(201);
    }
}
