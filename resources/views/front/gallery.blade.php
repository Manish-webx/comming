@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Events</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Events</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>

<!--=================================
listing -->
<section class="space-pb popup-gallery overflowx-h" style="margin-top: 50px;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title">
          <h2>Coming Keys Events</h2>
          <div class="sub-title text-end"> <span> A selection of our favourite corporate events and marketing activations</span></div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="owl-carousel testimonial-center" data-nav-dots="true" data-nav-arrow="false" data-items="3" data-md-items="3" data-sm-items="2" data-xs-items="2" data-xx-items="1" data-space="20" data-autoheight="false">
          @foreach ($result as $key)
          @if ($key->type === 'image')
              <div class="item">
                <div class="listing-item">
                  <div class="listing-image bg-overlay-half-bottom">
                       <a class="popup popup-single" href="{{ url('uploads/banner/'.$key->image) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="View">
                    <img class="img-fluid" src="{{ url('uploads/banner/'.$key->image) }}" alt="{{$key->img_alt}}">
                    </a>
                    <div class="listing-quick-box">
                      <a class="popup popup-single" href="{{ url('uploads/banner/'.$key->image) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="View"> <i class="fas fa-search-plus"></i> </a>
                    </div>
                  </div>
                </div>
              </div>
              @endif
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
<!--=================================
listing -->

<section class="space-ptb">
  <div class="container">
    <div class="row">
        @foreach ($result as $key)
          @if ($key->type === 'video')
      <div class="col-lg-6" style="margin-bottom: 20px;">
          <div class="h-400 border-radius d-flex text-center ps-3 pb-3 bg-overlay-black-10" style="border: 4px solid #cf953754;" data-jarallax='{"speed": 0.9}' data-jarallax-video="https://www.youtube.com/embed/{{getYoutubeIdFromUrl($key->video_url)}}">
                <a class="icon-btn icon-btn-lg video-btn btn-animation popup-youtube text-white" href="{{$key->video_url}}"><i class="fas fa-play fa-1x"></i></a>
            </div>
      </div>
       @endif
          @endforeach
    </div>
  </div>
</section>
@endsection