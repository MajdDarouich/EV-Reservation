@extends('layouts/contentNavbarLayout')

@section('title', __('Users'))

@section('content')
  <div class="row">
    <div class="col-md-12">

      {{-- Flash messages --}}
      @if (session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
        </div>
      @endif

      <div class="card mb-6">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-4">
          <div>
            <h5 class="mb-0">{{ __('Users') }}</h5>
            <small class="text-body">{{ __('Manage user accounts and roles') }}</small>
          </div>
          @can('users.create')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
              <i class="icon-base bx bx-plus me-1"></i> {{ __('Add New User') }}
            </button>
          @endcan
        </div>

        <div class="card-body border-bottom">
          <form method="GET" action="{{ route('user-management.index') }}" class="row g-4 align-items-center">
            <div class="col-md-4">
              <div class="input-group input-group-merge">
                <span class="input-group-text" id="userSearchAddon"><i class="icon-base bx bx-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="{{ __('Search by name, email or phone...') }}"
                  aria-label="{{ __('Search...') }}" aria-describedby="userSearchAddon" value="{{ request('search') }}" />
              </div>
            </div>
            <div class="col-md-auto">
              <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
              @if (request('search'))
                <a href="{{ route('user-management.index') }}" class="btn btn-outline-secondary">{{ __('Clear') }}</a>
              @endif
            </div>
          </form>
        </div>

        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th>{{ __('Full Name') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Phone Number') }}</th>
                <th>{{ __('Assigned Station') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Role') }}</th>
                <th>{{ __('Actions') }}</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              @forelse ($users as $user)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                          {{ strtoupper(substr($user->full_name, 0, 1)) }}
                        </span>
                      </div>
                      <span class="fw-medium">{{ $user->full_name }}</span>
                    </div>
                  </td>
                  <td>{{ $user->email }}</td>
                  <td>{{ $user->phone_number }}</td>
                  <td>{{ $user->assignedStation?->name ?? '—' }}</td>
                  <td>
                    <span class="badge bg-label-{{ $user->status->value === 'Active' ? 'success' : 'warning' }}">
                      {{ __($user->status->value) }}
                    </span>
                  </td>
                  <td>
                    @if ($user->roles->isNotEmpty())
                      <span class="badge bg-label-primary me-1">{{ ucfirst($user->roles->first()->name) }}</span>
                    @else
                      <span class="badge bg-label-secondary me-1">{{ __('No Role') }}</span>
                    @endif
                  </td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                      </button>
                      <div class="dropdown-menu">
                        @can('users.update')
                          <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal"
                            data-bs-target="#editUserModal{{ $user->id }}">
                            <i class="icon-base bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                          </a>
                        @endcan
                        @can('users.delete')
                          @unless ($user->hasRole('Super Admin'))
                            <a class="dropdown-item text-danger" href="javascript:void(0);"
                              onclick="document.getElementById('deleteUserForm{{ $user->id }}').submit();">
                              <i class="icon-base bx bx-trash me-1"></i> {{ __('Delete') }}
                            </a>
                          @endunless
                        @endcan
                      </div>
                    </div>

                    {{-- Hidden delete form (super-admin has no delete trigger above, so this never fires for that account) --}}
                    @unless ($user->hasRole('Super Admin'))
                      <form id="deleteUserForm{{ $user->id }}"
                        action="{{ route('user-management.destroy', $user->id) }}" method="POST" class="d-none"
                        onsubmit="return confirm('{{ __('Delete :name? This cannot be undone.', ['name' => $user->full_name]) }}');">
                        @csrf
                        @method('DELETE')
                      </form>
                    @endunless
                  </td>
                </tr>

                {{-- Edit User Modal --}}
                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <form method="POST" action="{{ route('user-management.update', $user->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title">{{ __('Edit User') }}</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-6">
                            <label for="fullName{{ $user->id }}" class="form-label">{{ __('Full Name') }}</label>
                            <div class="input-group input-group-merge">
                              <span class="input-group-text"><i class="icon-base bx bx-user"></i></span>
                              <input type="text" id="fullName{{ $user->id }}" name="full_name"
                                class="form-control" value="{{ $user->full_name }}" />
                            </div>
                          </div>
                          <div class="mb-6">
                            <label for="email{{ $user->id }}" class="form-label">{{ __('Email') }}</label>
                            <div class="input-group input-group-merge">
                              <span class="input-group-text"><i class="icon-base bx bx-envelope"></i></span>
                              <input type="email" id="email{{ $user->id }}" name="email" class="form-control"
                                value="{{ $user->email }}" />
                            </div>
                          </div>
                          <div class="mb-6">
                            <div class="form-password-toggle">
                              <label class="form-label" for="password{{ $user->id }}">{{ __('New Password') }} <span
                                  class="text-body">{{ __('(leave blank to keep current)') }}</span></label>
                              <div class="input-group input-group-merge">
                                <input type="password" id="password{{ $user->id }}" name="password"
                                  class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                <span class="input-group-text cursor-pointer"><i
                                    class="icon-base bx bx-hide"></i></span>
                              </div>
                            </div>
                          </div>
                          <div class="mb-6">
                            <label for="phoneNumber{{ $user->id }}" class="form-label">{{ __('Phone Number') }}</label>
                            <div class="input-group input-group-merge">
                              <span class="input-group-text"><i class="icon-base bx bx-phone"></i></span>
                              <input type="text" id="phoneNumber{{ $user->id }}" name="phone_number"
                                class="form-control phone-mask" value="{{ $user->phone_number }}" />
                            </div>
                          </div>
                          <div class="mb-6">
                            <label for="status{{ $user->id }}" class="form-label">{{ __('Status') }}</label>
                            <select id="status{{ $user->id }}" name="status" class="form-select">
                              <option value="Active" {{ $user->status->value === 'Active' ? 'selected' : '' }}>{{ __('Active') }}
                              </option>
                              <option value="Suspended" {{ $user->status->value === 'Suspended' ? 'selected' : '' }}>
                                {{ __('Suspended') }}</option>
                            </select>
                          </div>
                          <div class="mb-0">
                            <label for="role{{ $user->id }}" class="form-label">{{ __('Role') }}</label>
                            @if ($user->hasRole('Super Admin'))
                              {{-- Super Admin's role is locked: shown but not editable, and not submitted --}}
                              <select id="role{{ $user->id }}" class="form-select" disabled>
                                <option selected>Super Admin</option>
                              </select>
                              <div class="form-text">{{ __('The Super Admin role cannot be changed.') }}</div>
                            @else
                              <select id="role{{ $user->id }}" name="role" class="form-select role-select">
                                <option value="">{{ __('Select role') }}</option>
                                @foreach ($roles as $role)
                                  @continue($role->name === 'Super Admin')
                                  <option value="{{ $role->name }}"
                                    {{ $user->roles->contains('name', $role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                  </option>
                                @endforeach
                              </select>
                            @endif
                            <div class="mt-3 station-assignment" @if (!$user->hasRole('station manager')) hidden @endif>
                              <label for="station{{ $user->id }}" class="form-label">{{ __('Assigned Station') }}</label>
                              <select id="station{{ $user->id }}" name="station_id" class="form-select" @required($user->hasRole('station manager'))>
                                <option value="">{{ __('Select a station') }}</option>
                                @foreach ($stations as $station)
                                  <option value="{{ $station->id }}" @selected($user->station_id === $station->id)>{{ $station->name }}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                          <button type="submit" class="btn btn-primary">{{ __('Save changes') }}</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                {{-- /Edit User Modal --}}

              @empty
                <tr>
                  <td colspan="7" class="text-center py-6">
                    @if (request('search'))
                      {{ __('No users match :search.', ['search' => request('search')]) }}
                    @else
                      {{ __('No users found.') }}
                    @endif
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if (method_exists($users, 'links'))
          <div class="card-body">
            {{ $users->appends(request()->query())->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Add User Modal --}}
  <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form method="POST" action="{{ route('user-management.store') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">{{ __('Add New User') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
          </div>
          <div class="modal-body">
            <div class="mb-6">
              <label for="fullName" class="form-label">{{ __('Full Name') }}</label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="icon-base bx bx-user"></i></span>
                <input type="text" id="fullName" name="full_name"
                  class="form-control @error('full_name') is-invalid @enderror" placeholder="{{ __('Example full name') }}"
                  value="{{ old('full_name') }}" />
              </div>
              @error('full_name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="mt-3 station-assignment" @if (old('role') !== 'station manager') hidden @endif>
              <label for="station" class="form-label">{{ __('Assigned Station') }}</label>
              <select id="station" name="station_id" class="form-select" @required(old('role') === 'station manager')>
                <option value="">{{ __('Select a station') }}</option>
                @foreach ($stations as $station)
                  <option value="{{ $station->id }}" @selected(old('station_id') == $station->id)>{{ $station->name }}</option>
                @endforeach
              </select>
              @error('station_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-6">
              <label for="email" class="form-label">{{ __('Email') }}</label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="icon-base bx bx-envelope"></i></span>
                <input type="email" id="email" name="email"
                  class="form-control @error('email') is-invalid @enderror" placeholder="john.doe@example.com"
                  value="{{ old('email') }}" />
              </div>
              @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-6">
              <div class="form-password-toggle">
                <label class="form-label" for="password">{{ __('Password') }}</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                  <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                </div>
              </div>
              @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-6">
              <label for="phoneNumber" class="form-label">{{ __('Phone Number') }}</label>
              <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="icon-base bx bx-phone"></i></span>
                <input type="text" id="phoneNumber" name="phone_number"
                  class="form-control phone-mask @error('phone_number') is-invalid @enderror" placeholder="09********"
                  value="{{ old('phone_number') }}" />
              </div>
              @error('phone_number')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-0">
              <label for="role" class="form-label">{{ __('Role') }}</label>
              <select id="role" name="role" class="form-select role-select @error('role') is-invalid @enderror">
                <option value="">{{ __('Select role') }}</option>
                @foreach ($roles as $role)
                  @continue($role->name === 'Super Admin')
                  <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                    {{ ucfirst($role->name) }}
                  </option>
                @endforeach
              </select>
              @error('role')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Add User') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  {{-- /Add User Modal --}}

  <script>
    document.querySelectorAll('.role-select').forEach((roleSelect) => {
      const form = roleSelect.closest('form');
      const stationAssignment = form?.querySelector('.station-assignment');
      const stationSelect = stationAssignment?.querySelector('select');

      if (!stationAssignment || !stationSelect) return;

      const updateStationRequirement = () => {
        const isStationManager = roleSelect.value === 'station manager';
        stationAssignment.hidden = !isStationManager;
        stationSelect.required = isStationManager;
      };

      roleSelect.addEventListener('change', updateStationRequirement);
      updateStationRequirement();
    });
  </script>
@endsection
