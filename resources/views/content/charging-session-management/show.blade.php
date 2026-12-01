@extends('layouts/contentNavbarLayout')

@section('title', 'Reservation Details')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="mb-1">Reservation #{{ $reservation->id }}</h4>
        <p class="mb-0 text-body">Complete reservation and charging session information</p>
      </div>
      <a class="btn btn-outline-secondary" href="{{ route('charging-sessions.index') }}">Back</a>
    </div>

    @php
      $reservationAttributes = $reservation->getAttributes();
      $sessionAttributes = $reservation->chargingSession?->getAttributes() ?? [];
      $paymentAttributes = $reservation->chargingSession?->payment?->getAttributes() ?? ['status' => 'Unpaid'];
      $userAttributes = $reservation->user?->only(['id', 'full_name', 'email', 'phone_number', 'status']) ?? [];
      $vehicleAttributes = $reservation->vehicle?->getAttributes() ?? [];
      $connectorAttributes = $reservation->connector?->getAttributes() ?? [];
      $chargerAttributes = $reservation->connector?->charger?->getAttributes() ?? [];
      $stationAttributes = $reservation->connector?->charger?->station?->getAttributes() ?? [];
    @endphp

    <div class="row g-4">
      @foreach ([
        'Reservation' => $reservationAttributes,
        'Charging session' => $sessionAttributes,
        'Session payment' => $paymentAttributes,
        'User' => $userAttributes,
        'Vehicle' => $vehicleAttributes,
        'Connector' => $connectorAttributes,
        'Charger' => $chargerAttributes,
        'Station' => $stationAttributes,
      ] as $title => $attributes)
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-header">
              <h5 class="mb-0">{{ $title }}</h5>
            </div>
            <div class="table-responsive">
              <table class="table table-sm mb-0">
                <tbody>
                  @forelse ($attributes as $key => $value)
                    <tr>
                      <th class="text-nowrap">{{ str_replace('_', ' ', ucfirst($key)) }}</th>
                      <td>{{ is_null($value) ? '—' : (is_scalar($value) ? $value : json_encode($value)) }}</td>
                    </tr>
                  @empty
                    <tr><td class="text-body">No data available.</td></tr>
                  @endforelse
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
