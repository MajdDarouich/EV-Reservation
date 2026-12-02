@extends('layouts/contentNavbarLayout')

@section('title', __('Charging Session Details'))

@section('content')
@php
  $session = $reservation->chargingSession;
  $payment = $session?->payment;
  $charger = $reservation->connector?->charger;
  $station = $charger?->station;

  $details = [
    'Reservation' => [
      'Reservation #' => $reservation->id,
      'Status' => $reservation->status?->value,
      'Date' => $reservation->date,
      'Start time' => $reservation->start_time,
      'Arrival deadline' => $reservation->arrival_deadline,
      'Target SOC' => $reservation->target_SOC === null ? null : $reservation->target_SOC.'%',
      'Estimated duration' => $reservation->estimated_duration_minutes === null
        ? null
        : $reservation->estimated_duration_minutes.' '.__('minutes'),
    ],
    'Customer' => [
      'Name' => $reservation->user?->full_name,
      'Phone' => $reservation->user?->phone_number,
      'Email' => $reservation->user?->email,
    ],
    'Vehicle' => [
      'Model' => $reservation->vehicle?->model,
      'License plate' => $reservation->vehicle?->license_plate,
    ],
    'Charging equipment' => [
      'Station' => $station?->name,
      'Address' => $station?->address,
      'Charger' => $charger?->code,
      'Power' => $charger?->power_kw === null ? null : $charger->power_kw.' kW',
      'Connector' => $reservation->connector?->code,
    ],
    'Charging session' => [
      'Status' => $session?->charging_status?->value ?? 'Not started',
      'Started' => $session?->actual_start_time,
      'Stopped' => $session?->actual_end_time,
      'Current SOC' => $session?->current_SOC === null ? null : $session->current_SOC.'%',
      'Target SOC' => $session?->target_SOC === null ? null : $session->target_SOC.'%',
      'Energy delivered' => $session?->energy_delivered_kWh === null
        ? null
        : $session->energy_delivered_kWh.' kWh',
      'Energy cost' => $session?->energy_cost === null
        ? null
        : '$'.number_format((float) $session->energy_cost, 2),
      'Overstay fee' => $session?->overstay_fee === null
        ? null
        : '$'.number_format((float) $session->overstay_fee, 2),
      'Final cost' => $session?->final_cost === null
        ? null
        : '$'.number_format((float) $session->final_cost, 2),
      'Car left at' => $session?->car_left_at,
    ],
    'Payment' => [
      'Status' => $payment ? 'Paid' : 'Unpaid',
      'Method' => $payment?->payment_method
        ? ucfirst(str_replace('_', ' ', $payment->payment_method))
        : null,
      'Amount' => $payment
        ? '$'.number_format($payment->amount_cents / 100, 2)
        : null,
      'Paid at' => $payment?->paid_at,
      'Recorded by' => $payment?->recordedBy?->full_name,
    ],
  ];
@endphp

<div class="row">
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="mb-1">{{ __('Charging Session') }} #{{ $reservation->id }}</h4>
        <p class="mb-0 text-body">{{ __('Key reservation, charging, and payment details') }}</p>
      </div>
      <a class="btn btn-outline-secondary" href="{{ route('charging-sessions.index') }}">{{ __('Back') }}</a>
    </div>

    <div class="row g-4">
      @foreach ($details as $title => $attributes)
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-header">
              <h5 class="mb-0">{{ __($title) }}</h5>
            </div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <tbody>
                  @foreach ($attributes as $label => $value)
                    @if ($value !== null && $value !== '')
                      <tr>
                        <th class="text-nowrap">{{ __($label) }}</th>
                        <td>{{ in_array($label, ['Status', 'Method'], true) ? __($value) : $value }}</td>
                      </tr>
                    @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
