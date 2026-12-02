@extends('layouts/contentNavbarLayout')

@section('title', __('Charging Sessions'))

@section('content')
<div class="row">
  <div class="col-md-12">
    @if (session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0">{{ __('Charging Sessions') }}</h5>
          <small class="text-body">{{ __('Manage arrivals, charging, and cancellations') }}</small>
        </div>
        <form method="GET" class="d-flex gap-2">
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">{{ __('All statuses') }}</option>
            @foreach (['Confirmed', 'Cancelled', 'No Show', 'Completed'] as $status)
              <option value="{{ $status }}" @selected(request('status') === $status)>{{ __($status) }}</option>
            @endforeach
          </select>
        </form>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              <th>{{ __('Reservation') }}</th>
              <th>{{ __('User') }}</th>
              <th>{{ __('Station / Charger') }}</th>
              <th>{{ __('Schedule') }}</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Charging') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($reservations as $reservation)
              @php
                $status = $reservation->status?->value ?? (string) $reservation->status;
                $color = match ($status) {
                  'Confirmed' => 'info',
                  'Completed' => 'success',
                  'Cancelled', 'No Show' => 'danger',
                  default => 'secondary',
                };
                $session = $reservation->chargingSession;
                $sessionStatus = $session?->charging_status?->value ?? 'Not started';
                $sessionPayment = $session?->payment;
                $paymentMethodLabel = match ($sessionPayment?->payment_method) {
                  'cash' => 'Cash',
                  'wallet' => 'Wallet',
                  'stripe_wallet' => 'Stripe Wallet',
                  default => null,
                };
              @endphp
              <tr>
                <td class="fw-medium">#{{ $reservation->id }}</td>
                <td>{{ $reservation->user?->full_name ?? '—' }}</td>
                <td>
                  {{ $reservation->connector?->charger?->station?->name ?? '—' }}<br>
                  <small class="text-body">{{ $reservation->connector?->charger?->serial_number ?? '—' }}</small>
                </td>
                <td>
                  {{ $reservation->date }}<br>
                  <small class="text-body">{{ $reservation->start_time }} - {{ $reservation->arrival_deadline }}</small>
                </td>
                <td>                <span class="badge bg-label-{{ $color }}">{{ __($status) }}</span></td>
                <td>
                  <span class="badge bg-label-{{ $session ? 'primary' : 'secondary' }}">{{ __($sessionStatus) }}</span>
                  @if ($session)
                    <br><small>{{ $session->current_SOC }}% SOC</small>
                  @endif
                </td>
                <td>
                  @if ($session)
                    <strong>${{ number_format((float) $session->final_cost, 2) }}</strong>
                    @if ($sessionPayment)
                      <br><span class="badge bg-label-success">{{ __('Paid') }} · {{ $paymentMethodLabel ? __($paymentMethodLabel) : '' }}</span>
                      @if ($sessionPayment->payment_method === 'cash')
                        <br><small>{{ __('Collected by staff') }}</small>
                      @endif
                    @elseif ($session->car_left_at)
                      <br><span class="badge bg-label-danger">{{ __('Unpaid') }}</span>
                      <br><small>{{ __('Wallet available: $:amount', ['amount' => number_format(($reservation->user?->wallet_balance_cents ?? 0) / 100, 2)]) }}</small>
                    @else
                      <br><span class="badge bg-label-secondary">{{ __('Not finalized') }}</span>
                    @endif
                  @else
                    —
                  @endif
                </td>
                <td>
                  <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('charging-sessions.show', $reservation) }}">
                      {{ __('Details') }}
                    </a>
                    @if ($status === 'Confirmed' && ! $session)
                      @can('sessions.create')
                        <form method="POST" action="{{ route('charging-sessions.start', $reservation) }}">
                          @csrf
                          <button class="btn btn-sm btn-primary" type="submit">{{ __('Start') }}</button>
                        </form>
                      @endcan
                      @can('reservations.update')
                        <form method="POST" action="{{ route('charging-sessions.cancel', $reservation) }}" onsubmit="return confirm('{{ __('Cancel this reservation?') }}');">
                          @csrf
                          <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('Cancel') }}</button>
                        </form>
                      @endcan
                    @endif
                    @if ($session?->charging_status?->value === 'In Progress')
                      @can('sessions.update')
                        <form method="POST" action="{{ route('charging-sessions.stop', $reservation) }}" onsubmit="return confirm('{{ __('Stop this charging session?') }}');">
                          @csrf
                          <button class="btn btn-sm btn-warning" type="submit">{{ __('Stop') }}</button>
                        </form>
                      @endcan
                    @endif
                    @if ($session?->charging_status?->value === 'Completed' && ! $sessionPayment)
                      @can('sessions.update')
                        @can('payments.create')
                          <form method="POST" action="{{ route('charging-sessions.car-left', $reservation) }}" class="d-flex flex-column gap-1">
                            @csrf
                            @if ($session->car_left_at)
                              <small class="text-body">{{ __('Car left; payment is due') }}</small>
                              <button class="btn btn-sm btn-outline-primary" type="submit" name="payment_method" value="wallet"
                                onclick="return confirm('{{ __('Deduct $:amount from the user wallet?', ['amount' => number_format((float) $session->final_cost, 2)]) }}');">
                                {{ __('Pay from wallet') }}
                              </button>
                              <button class="btn btn-sm btn-outline-success" type="submit" name="payment_method" value="cash"
                                onclick="return confirm('{{ __('Confirm receipt of $:amount in cash?', ['amount' => number_format((float) $session->final_cost, 2)]) }}');">
                                {{ __('Record cash received') }}
                              </button>
                            @else
                              <button class="btn btn-sm btn-outline-primary" type="submit" name="payment_method" value="wallet"
                                onclick="return confirm('{{ __('Mark the car as left and deduct $:amount from the wallet?', ['amount' => number_format((float) $session->final_cost, 2)]) }}');">
                                {{ __('Car left · Wallet') }}
                              </button>
                              <button class="btn btn-sm btn-outline-success" type="submit" name="payment_method" value="cash"
                                onclick="return confirm('{{ __('Confirm receipt of $:amount in cash and mark the car as left?', ['amount' => number_format((float) $session->final_cost, 2)]) }}');">
                                {{ __('Car left · Cash') }}
                              </button>
                            @endif
                          </form>
                        @endcan
                      @endcan
                    @endif
                  </div>
                  @if ($session?->cancelled_by)
                    <small class="d-block text-body mt-1">
                      {{ __('Stopped by: :person', ['person' => __($session->cancelled_by === 'station_staff' ? 'Staff' : 'User')]) }}<br>
                      {{ __('Reason: :reason', ['reason' => $session->cancellation_reason]) }}
                    </small>
                  @endif
                  @if ($reservation->cancelled_by)
                    <small class="d-block text-body mt-1">
                      {{ __('Reservation cancelled by:') }}
                      {{ __($reservation->cancelled_by === 'station_staff' ? 'Staff' : 'User') }}<br>
                      {{ __('Reason: :reason', ['reason' => $reservation->cancellation_reason]) }}
                    </small>
                  @endif
                  @if ($session?->car_left_at)
                    <small class="d-block text-body mt-1">{{ __('Car left: :time', ['time' => $session->car_left_at]) }}</small>
                  @endif
                  @if ($sessionPayment)
                    <small class="d-block text-body mt-1">
                      {{ __('Paid at: :time', ['time' => $sessionPayment->paid_at]) }}<br>
                      @if ($sessionPayment->recordedBy)
                        {{ __('Recorded by: :name', ['name' => $sessionPayment->recordedBy->full_name]) }}
                      @endif
                    </small>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center py-6">{{ __('No reservations found.') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer">{{ $reservations->links() }}</div>
    </div>
  </div>
</div>
@endsection
