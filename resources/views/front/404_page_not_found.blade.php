@extends('front.include.master')

@section('content')

<section class="page-title bg-holder bg-overlay-black-50"
  style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-8 text-center">
        <h3 class="text-white mb-3">404 Page Not Found</h3>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center">
            <li class="breadcrumb-item">
              <a href="{{ url('/') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">404 Error</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>

<!-- ============================= -->
<section class="space-ptb">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">

        <div class="error-box">
          <h1 class="display-1 fw-bold text-primary">404</h1>
          <h4 class="mb-3">Oops! Page not found</h4>
          <p class="mb-4 text-muted">
            The page you are looking for might have been removed,
            had its name changed, or is temporarily unavailable.
          </p>

          <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="fas fa-home me-2"></i> Back to Home
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- ============================= -->

@endsection
