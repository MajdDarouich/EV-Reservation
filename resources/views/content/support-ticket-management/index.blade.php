@extends('layouts/contentNavbarLayout')

@section('title', __('Support Tickets'))

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
    <div>
      <h4 class="mb-1">{{ __('Support Tickets') }}</h4>
      <p class="mb-0 text-body-secondary">{{ __('Review customer support requests.') }}</p>
    </div>
    <form method="GET" class="d-flex gap-2">
      <select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">{{ __('All statuses') }}</option>
        @foreach ($statuses as $status)
          <option value="{{ $status }}" @selected(request('status') === $status)>{{ __($status) }}</option>
        @endforeach
      </select>
    </form>
  </div>

  <div class="card">
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>{{ __('Ticket') }}</th>
            <th>{{ __('Type') }}</th>
            <th>{{ __('Customer') }}</th>
            <th>{{ __('Station') }}</th>
            <th>{{ __('Assigned to') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Created') }}</th>
            <th>{{ __('Actions') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($tickets as $ticket)
            <tr>
              <td>#{{ $ticket->id }}</td>
              <td>{{ __(str($ticket->category)->replace('_', ' ')->title()->toString()) }}</td>
              <td>{{ $ticket->user?->full_name ?? '—' }}</td>
              <td>{{ $ticket->station?->name ?? '—' }}</td>
              <td>{{ $ticket->assignedStaff?->full_name ?? __('Unassigned') }}</td>
              <td><span class="badge bg-label-primary">{{ __($ticket->status) }}</span></td>
              <td>{{ $ticket->created_at?->format('Y-m-d H:i') }}</td>
              <td>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('support-tickets.show', $ticket) }}">
                  {{ __('View ticket') }}
                </a>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center py-6">{{ __('No support tickets found.') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $tickets->links() }}</div>
  </div>
@endsection
