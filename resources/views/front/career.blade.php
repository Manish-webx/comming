@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Careers</h1>
        <p class="text-white lead">Let success motivate you. Find a picture of what epitomizes success to you and then pull it out when you.</p>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home/Careers</a></li>
            
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<section class="space-pb" style="margin-top: 50px;">
  <div class="container">

    <div class="row">
    
      <div class="col-lg-3 col-md-6">
        <div class="text-center mb-4 mb-lg-0 shadow-sm border border-radius p-4">
          <div class="feature-info-icon mb-3">
            <i class="flaticon-customer text-primary fa-3x"></i>
          </div>
          <div class="feature-info-content">
            <h2 class="h6 text-black mb-3">Best talented people</h2>
            <p>Remind yourself the only thing stopping you is yourself.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="text-center mb-4 mb-lg-0 shadow-sm border border-radius p-4">
          <div class="feature-info-icon mb-3">
            <i class="flaticon-chat-1 text-primary fa-3x"></i>
          </div>
          <div class="feature-info-content">
            <h2 class="h6 text-black mb-3">Easy to communicate</h2>
            <p>Success is something of which we all want more.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="text-center mb-4 mb-md-0 shadow-sm border border-radius p-4">
          <div class="feature-info-icon mb-3">
            <i class="flaticon-article text-primary fa-3x"></i>
          </div>
          <div class="feature-info-content">
            <h2 class="h6 text-black mb-3">Easy to find listing</h2>
            <p>Most people believe that success is difficult.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="text-center bg-white shadow-sm border border-radius p-4">
          <div class="feature-info-icon mb-3">
            <i class="flaticon-internet text-primary fa-3x"></i>
          </div>
          <div class="feature-info-content">
            <h2 class="h6 text-black mb-3">Recruitment option</h2>
            <p>believing in yourself and those around you.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!--=================================
Frequently asked questions -->
<style>
 .card-body h1,
 .card-body h2,
 .card-body h3,
 .card-body h4{
    font-size: 16px;
    font-weight: 500;
    letter-spacing: 0px;
  }
</style>
<section class="space-pb">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="section-title">
          <h2>Current Career Opportunities At Coming Keys</h2>
          <div class="sub-title text-end"> <span> Reflect and experiment until you find the right.</span></div>
        </div>
        <div class="accordion-style-2" id="accordion">
        @foreach ($faqs as $k => $key)  
          <div class="card">
            <div class="card-header" id="headingOne">
              <h2 class="accordion-title h5 mb-0">
              <button class="btn btn-link d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#collapseOne_{{$key->id}}" aria-expanded="true" aria-controls="collapseOne_{{$key->id}}">{{$key->title}} <i class="fas fa-chevron-down fa-xs"></i></button>
              </h2>
            </div>
            <div id="collapseOne_{{$key->id}}" class="collapse @if($k==0) show @endif accordion-content" aria-labelledby="headingOne" data-bs-parent="#accordion">
              <div class="card-body">
              @php
                $jobDesc = preg_replace('/<(\/?)h[1-3]\b([^>]*)>/i', '<$1h3$2>', (string) $key->description);
                $jobDesc = preg_replace('/<(\/?)h[4-6]\b([^>]*)>/i', '<$1h4$2>', $jobDesc);
              @endphp
              {!! $jobDesc !!}
              <!--<p>To apply on this job, email your resume at hr@comingkeys.com</p>-->
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
    <div class="row mt-4 text-center">
      <div class="col-12">
        <p>Don’t see a role that fits? Send us your resume at <a href="mailto:hr@comingkeys.in">hr@comingkeys.in</a></p>
      </div>
    </div>
  </div>
</section>
<!--=================================
Frequently asked questions -->
@endsection