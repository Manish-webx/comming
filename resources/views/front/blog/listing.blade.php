@extends('front.include.master')

@section('content')
<style>
.letterSpacing0{
        letter-spacing: 0;
}
.customH2{
    font-size: 1.25rem;
    font-weight: 300;
    letter-spacing: 0;
}
</style>
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/01.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-7 text-center">
        <h2 class="text-white letterSpacing0">Latest Real Estate News and Updates</h2>
        <h2 class="text-white lead customH2 ">Property Guides and Insights in Gurgaon</h2>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Latest Real Estate News and Updates</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<section class="space-ptb bg-light">
  <div class="container">
    <div class="row">
      
      <div class="col-lg-12 mt-4 mt-md-0">
        
        <div class="row">
        @if(count($BlogData)>0)
        @foreach ($BlogData as $k => $key)
          <div class="col-lg-4 mb-4">
            <div class="listing-item">
                <a href="{{url('blog/'.$key->slug)}}.html">
                <div class="listing-image bg-overlay-half-bottom">
                    <img class="img-fluid" src="{{ url('uploads/blog/'.$key->image) }}" alt="{{$key->img_alt}}" style="height:250px;">
                </div>
                </a>
              <div class="listing-details">
                <div class="listing-details-inner">
                  <div class="listing-title">
                    <h6 style="margin-bottom: 10px;"><a href="{{url('blog/'.$key->slug)}}.html">{!! Str::words($key->title, 10, ' ...') !!}</a></h6>
                  </div>
                  <div class="listing-rating-call">
                    <a class="listing-call" style="margin-left: 0px;"><i class="fas fa-clock"></i> {{date('F d,Y', strtotime($key->created_at))}}</a>
                  </div>
                </div>
                <div class="listing-bottom">
                  <a class="listing-loaction"> <i class="fas fa-user"></i> By Admin</a>
                  <a href="{{url('blog/'.$key->slug)}}.html" class="listing-open">View Details</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
            @else
                                <div class="col-lg-12 mb-4">
                                    <div style="padding:10px;">Property not available</div>
                                </div>
                                @endif
        </div>
        <!-- <div class="row">
          <div class="col-12">
            <ul class="pagination mt-5">
              <li class="page-item disabled me-auto">
                <span class="page-link b-radius-none">Prev</span>
              </li>
              <li class="page-item active" aria-current="page"><span class="page-link">1 </span> <span class="sr-only">(current)</span></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item ms-auto">
                <a class="page-link b-radius-none" href="#">Next</a>
              </li>
            </ul>
          </div>
        </div> -->
         @if ($BlogData->hasPages())
                            <!--pagination starts-->
                            <div class="post-nav nav-res pt-50  ">
                                <div class="row">
                                    <div class="col-md-12 offset-md-2  col-xs-12 ">
                                        <div class="page-num text-center">
                                            {{ $BlogData->withQueryString()->links('pagination.custom') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--pagination ends-->
                            @endif
      </div>
    </div>
  </div>
</section>
@endsection