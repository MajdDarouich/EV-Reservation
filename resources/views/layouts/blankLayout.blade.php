@isset($pageConfigs)
{!! Helper::updatePageConfig($pageConfigs) !!}
@endisset


@extends('layouts/commonMaster')

@section('layoutContent')
<div class="position-fixed top-0 end-0 m-4" style="z-index: 1090;">
  @include('_partials.language-switcher')
</div>
<!-- Content -->
@yield('content')
<!--/ Content -->
@endsection
