@extends('layouts/contentNavbarLayout')

@section('title', __('Dashboard'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
  <div>
    <h4 class="mb-1">{{ __('EV Reservation Dashboard') }}</h4>
    <p class="mb-0 text-body-secondary">{{ __('System performance and charging activity at a glance.') }}</p>
  </div>
  @can('sessions.view')
    <a href="{{ route('charging-sessions.index') }}" class="btn btn-primary">
      <i class="icon-base bx bx-bolt-circle me-1"></i>
      {{ __('Manage charging sessions') }}
    </a>
  @endcan
</div>

<div class="row g-4 mb-6">
  @foreach ([
    ['label' => 'Stations', 'value' => number_format($stationCount), 'detail' => __(':count active', ['count' => number_format($activeStationCount)]), 'icon' => 'bx-map-pin', 'route' => 'stations.index', 'permission' => 'stations.view'],
    ['label' => 'Chargers', 'value' => number_format($chargerCount), 'detail' => __(':available available · :out out of service', ['available' => number_format($availableChargerCount), 'out' => number_format($outOfServiceChargerCount)]), 'icon' => 'bx-plug', 'route' => 'chargers.index', 'permission' => 'chargers.view'],
    ['label' => 'Reservations created this month', 'value' => number_format($monthlyReservationCount), 'detail' => __(':count total reservations', ['count' => number_format($reservationCount)]), 'icon' => 'bx-calendar-check', 'route' => 'charging-sessions.index', 'permission' => 'sessions.view'],
    ['label' => 'Active sessions', 'value' => number_format($activeSessionCount), 'detail' => __(':count completed sessions', ['count' => number_format($completedSessionCount)]), 'icon' => 'bx-bolt-circle', 'route' => 'charging-sessions.index', 'permission' => 'sessions.view'],
    ['label' => 'Charging revenue this month', 'value' => '$' . number_format($monthlyRevenueCents / 100, 2), 'detail' => '$' . number_format($totalRevenueCents / 100, 2) . ' ' . __('paid all time'), 'icon' => 'bx-dollar-circle', 'route' => 'charging-sessions.index', 'permission' => 'sessions.view'],
    ['label' => 'Energy delivered', 'value' => number_format($energyDeliveredKwh, 1) . ' kWh', 'detail' => __('Across all charging sessions'), 'icon' => 'bx-shape-circle', 'route' => 'charging-sessions.index', 'permission' => 'sessions.view'],
  ] as $stat)
    <div class="col-sm-6 col-xl-4">
      @can($stat['permission'])
        <a href="{{ route($stat['route']) }}" class="text-decoration-none">
      @endcan
      <div class="card h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <span class="avatar avatar-lg rounded bg-label-primary">
            <i class="icon-base bx {{ $stat['icon'] }} icon-lg"></i>
          </span>
          <div class="min-w-0">
            <p class="mb-1 text-body-secondary">{{ __($stat['label']) }}</p>
            <h4 class="mb-1 text-heading">{{ $stat['value'] }}</h4>
            <small class="text-body-secondary">{{ $stat['detail'] }}</small>
          </div>
        </div>
      </div>
      @can($stat['permission'])
        </a>
      @endcan
    </div>
  @endforeach
</div>

<div class="row g-4 mb-6">
  <div class="col-xl-8">
    <div class="card h-100">
      <div class="card-header">
        <h5 class="mb-1">{{ __('Reservation trend') }}</h5>
        <small class="text-body-secondary">{{ __('Reservations created over the last six months') }}</small>
      </div>
      <div class="card-body">
        @php
          $maxMonthlyReservations = max(1, (int) $monthlyReservations->max('count'));
        @endphp
        <div class="d-flex align-items-end justify-content-around gap-3" style="height: 220px;" role="img" aria-label="Reservation counts over the last six months">
          @foreach ($monthlyReservations as $month)
            <div class="d-flex flex-column align-items-center justify-content-end gap-2 h-100 flex-fill">
              <small class="text-body-secondary">{{ number_format($month['count']) }}</small>
              <div class="w-100 rounded-top bg-primary" style="height: {{ max(4, (int) round($month['count'] / $maxMonthlyReservations * 100)) }}%;"></div>
              <small class="text-body-secondary">{{ $month['label'] }}</small>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card h-100">
      <div class="card-header">
        <h5 class="mb-1">{{ __('Reservation status') }}</h5>
        <small class="text-body-secondary">{{ __(':count reservations in total', ['count' => number_format($reservationCount)]) }}</small>
      </div>
      <div class="card-body">
        @php
          $statusColors = [
            'Pending' => 'warning',
            'Confirmed' => 'primary',
            'Completed' => 'success',
            'Cancelled' => 'danger',
            'No Show' => 'secondary',
          ];
        @endphp
        @foreach ($reservationStatusBreakdown as $status)
          @php
            $percentage = $reservationCount > 0 ? (int) round($status['count'] / $reservationCount * 100) : 0;
          @endphp
          <div class="mb-4">
            <div class="d-flex justify-content-between mb-1">
              <span>{{ __($status['label']) }}</span>
              <span class="text-body-secondary">{{ number_format($status['count']) }} · {{ $percentage }}%</span>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-{{ $statusColors[$status['label']] }}" role="progressbar"
                style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">{{ __('Operations') }}</h5>
  </div>
  <div class="card-body">
    <div class="d-flex flex-wrap gap-3">
      <a href="{{ route('stations.index') }}" class="btn btn-outline-primary">
        <i class="icon-base bx bx-map-pin me-1"></i> {{ __('Stations') }}
      </a>
      <a href="{{ route('chargers.index') }}" class="btn btn-outline-primary">
        <i class="icon-base bx bx-plug me-1"></i> {{ __('Chargers') }}
      </a>
      <a href="{{ route('charging-sessions.index') }}" class="btn btn-outline-primary">
        <i class="icon-base bx bx-bolt-circle me-1"></i> {{ __('Charging Sessions') }}
      </a>
      <a href="{{ route('user-management.index') }}" class="btn btn-outline-primary">
        <i class="icon-base bx bx-group me-1"></i> {{ __('Users') }}
      </a>
    </div>
  </div>
</div>
@endsection
