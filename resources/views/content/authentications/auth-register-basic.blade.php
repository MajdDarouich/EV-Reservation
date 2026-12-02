@extends('layouts/blankLayout')

@section('title', __('Create Account'))

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <!-- Register Card -->
        <div class="card px-sm-6 px-0">
          <div class="card-body">
            <!-- Logo -->
            <div class="app-brand justify-content-center mb-6">
              <a href="{{ url('/') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">@include('_partials.macros')</span>
                <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>
              </a>
            </div>
            <!-- /Logo -->
            <h4 class="mb-1">{{ __('Adventure starts here 🚀') }}</h4>
            <p class="mb-6">{{ __('Make your app management easy and fun!') }}</p>

            <form id="formAuthentication" class="mb-6" action="{{ url('/') }}" method="GET">
              <div class="mb-6">
                <label for="username" class="form-label">{{ __('Username') }}</label>
                <input type="text" class="form-control" id="username" name="username"
                  placeholder="{{ __('Enter your username') }}" autofocus />
              </div>
              <div class="mb-6">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="{{ __('Enter your email') }}" />
              </div>
              <div class="form-password-toggle">
                <label class="form-label" for="password">{{ __('Password') }}</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control" name="password"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    aria-describedby="password" />
                  <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                </div>
              </div>
              <div class="my-7">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" />
                  <label class="form-check-label" for="terms-conditions">
                    {{ __('I agree to') }}
                    <a href="javascript:void(0);">{{ __('privacy policy & terms') }}</a>
                  </label>
                </div>
              </div>
              <button class="btn btn-primary d-grid w-100">{{ __('Sign up') }}</button>
            </form>

            <p class="text-center">
              <span>{{ __('Already have an account?') }}</span>
              <a href="{{ route('login') }}">
                <span>{{ __('Sign in instead') }}</span>
              </a>
            </p>
          </div>
        </div>
        <!-- Register Card -->
      </div>
    </div>
  </div>
@endsection
