<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SupportTicketManagementController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $canManageTickets = $this->canManageTickets($user);
        $canViewAllTickets = $this->canViewAllTickets($user);

        $tickets = SupportTicket::query()
            ->with(['user:id,full_name,email', 'station:id,name', 'charger:id,model,serial_number', 'assignedStaff:id,full_name'])
            ->when(! $canViewAllTickets, function ($query) use ($user) {
                $query->where('station_id', $user->station_id ?? 0);
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('content.support-ticket-management.index', [
            'tickets' => $tickets,
            'statuses' => SupportTicket::STATUSES,
        ]);
    }

    public function show(Request $request, SupportTicket $supportTicket)
    {
        $user = $request->user();
        $canManageTickets = $this->canManageTickets($user);
        $canViewAllTickets = $this->canViewAllTickets($user);
        abort_unless($canViewAllTickets || ($user->station_id && (int) $supportTicket->station_id === (int) $user->station_id), 403);

        $supportTicket->load([
            'user:id,full_name,email,phone_number',
            'station:id,name,address,city,country',
            'charger:id,model,serial_number',
            'chargingSession:id,reservation_id,charging_status',
            'assignedStaff:id,full_name',
            'replies.user:id,full_name',
        ]);

        $supportStaff = $canManageTickets
            ? User::role('support staff')->orderBy('full_name')->get(['id', 'full_name'])
            : collect();

        return view('content.support-ticket-management.show', [
            'ticket' => $supportTicket,
            'statuses' => SupportTicket::STATUSES,
            'supportStaff' => $supportStaff,
            'canManageTickets' => $canManageTickets,
        ]);
    }

    public function updateStatus(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', SupportTicket::STATUSES)],
        ]);

        $supportTicket->update(['status' => $validated['status']]);

        return back()->with('success', 'Ticket status updated.');
    }

    public function assign(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
        ]);

        $staff = User::role('support staff')->find($validated['assigned_to']);
        if (! $staff) {
            throw ValidationException::withMessages([
                'assigned_to' => 'Tickets can only be assigned to support staff.',
            ]);
        }

        $supportTicket->update(['assigned_to' => $staff->id]);

        return back()->with('success', 'Ticket assigned to support staff.');
    }

    public function reply(Request $request, SupportTicket $supportTicket)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $supportTicket->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Reply sent.');
    }

    private function canManageTickets(User $user): bool
    {
        return $user->hasAnyRole(['support staff', 'Super Admin']) && $user->can('tickets.update');
    }

    private function canViewAllTickets(User $user): bool
    {
        return $user->hasAnyRole(['support staff', 'Super Admin']);
    }
}
