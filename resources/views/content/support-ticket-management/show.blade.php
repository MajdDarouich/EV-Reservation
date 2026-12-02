@extends('layouts/contentNavbarLayout')

@section('title', __('Ticket #:id', ['id' => $ticket->id]))

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
    <div>
      <h4 class="mb-1">{{ __('Ticket #:id', ['id' => $ticket->id]) }}</h4>
      <p class="mb-0 text-body-secondary">{{ __(str($ticket->category)->replace('_', ' ')->title()->toString()) }}</p>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('support-tickets.index') }}">{{ __('Back to tickets') }}</a>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
          <h5 class="mb-0">{{ __('Ticket description') }}</h5>
          <span class="badge bg-label-primary">{{ __($ticket->status) }}</span>
        </div>
        <div class="card-body">
          <p class="mb-4">{{ $ticket->description }}</p>
          <dl class="row mb-0">
            <dt class="col-sm-4">{{ __('Customer') }}</dt>
            <dd class="col-sm-8">{{ $ticket->user?->full_name }} ({{ $ticket->user?->email }})</dd>
            <dt class="col-sm-4">{{ __('Station') }}</dt>
            <dd class="col-sm-8">{{ $ticket->station?->name ?? '—' }}</dd>
            <dt class="col-sm-4">{{ __('Charger') }}</dt>
            <dd class="col-sm-8">{{ $ticket->charger?->serial_number ?? '—' }} {{ $ticket->charger?->model }}</dd>
            <dt class="col-sm-4">{{ __('Charging session') }}</dt>
            <dd class="col-sm-8">{{ $ticket->charging_session_id ?? '—' }}</dd>
            <dt class="col-sm-4">{{ __('Assigned to') }}</dt>
            <dd class="col-sm-8">{{ $ticket->assignedStaff?->full_name ?? __('Unassigned') }}</dd>
          </dl>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h5 class="mb-0">{{ __('Conversation') }}</h5></div>
        <div class="card-body">
          @forelse ($ticket->replies as $reply)
            <div class="border-bottom pb-3 mb-3">
              <div class="d-flex justify-content-between gap-3">
                <strong>{{ $reply->user?->full_name }}</strong>
                <small class="text-body-secondary">{{ $reply->created_at?->format('Y-m-d H:i') }}</small>
              </div>
              <p class="mb-0 mt-2">{{ $reply->body }}</p>
            </div>
          @empty
            <p class="text-body-secondary">{{ __('No replies yet.') }}</p>
          @endforelse

          @if ($canManageTickets)
            <form method="POST" action="{{ route('support-tickets.reply', $ticket) }}">
              @csrf
              <label for="replyBody" class="form-label">{{ __('Reply to ticket') }}</label>
              <textarea id="replyBody" name="body" rows="4" maxlength="5000" required class="form-control mb-3">{{ old('body') }}</textarea>
              <button type="submit" class="btn btn-primary">{{ __('Send reply') }}</button>
            </form>
          @endif
        </div>
      </div>
    </div>

    @if ($canManageTickets)
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-header"><h5 class="mb-0">{{ __('Update status') }}</h5></div>
          <div class="card-body">
            <form method="POST" action="{{ route('support-tickets.status', $ticket) }}">
              @csrf
              @method('PATCH')
              <select name="status" class="form-select mb-3">
                @foreach ($statuses as $status)
                  <option value="{{ $status }}" @selected($ticket->status === $status)>{{ __($status) }}</option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary">{{ __('Save status') }}</button>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h5 class="mb-0">{{ __('Assign support staff') }}</h5></div>
          <div class="card-body">
            <form method="POST" action="{{ route('support-tickets.assign', $ticket) }}">
              @csrf
              @method('PATCH')
              <select name="assigned_to" class="form-select mb-3" required>
                <option value="">{{ __('Select support staff') }}</option>
                @foreach ($supportStaff as $staff)
                  <option value="{{ $staff->id }}" @selected($ticket->assigned_to === $staff->id)>{{ $staff->full_name }}</option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary">{{ __('Assign ticket') }}</button>
            </form>
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection
