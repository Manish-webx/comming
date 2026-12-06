@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Life At Coming Keys</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home / Life At Coming Keys</a></li>
            
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>

<section class="space-pb" style="margin-top: 50px;">
        @if(count($services)>0)
        <!--About section starts-->
        @foreach ($services as $key)
        @if($loop->iteration % 2 != 0)
        <div class="about-section  about-page-section-space pt-130 " style="margin-top: 50px;">
            <div class="container">
                <div class="row align-items-center border shadow-sm p-4 py-5 h-100 border-radius">
                    <div class="col-md-5 mt-4 mt-md-0">
                        <div class="testimonial-video1">
                            <img src="{{ url('uploads/lifeatcominkeys/'.$key->image) }}" alt="{{$key->img_alt}}" style="border-radius: 9px;" class="img-fluid border-radius">
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="section-title v3">
                            <h2>{{$key->title}}</h2>
                            <p>{!! $key->description !!}</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        @else 
        <div class="about-section  about-page-section-space pt-130" style="margin-top: 50px;">
            <div class="container">
                <div class="row align-items-center border shadow-sm p-4 py-5 h-100 border-radius">
                    
                    <div class="col-md-7">
                        <div class="section-title v3">
                            <h2>{{$key->title}}</h2>
                            <p>{!! $key->description !!}</p>
                        </div>
                    </div>
                    <div class="col-md-5 mt-4 mt-md-0">
                        <div class="testimonial-video1">
                            <img src="{{ url('uploads/lifeatcominkeys/'.$key->image) }}" alt="{{$key->img_alt}}" style="border-radius: 9px;" class="img-fluid border-radius">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        @endif
        @endforeach
        <!--About section ends-->
        @else 
        <div class="about-section  about-page-section-space pt-130">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="about-text res-box">
                            <p><strong>Comming soon ...</strong></p>
                        </div>
                    </div>
                    
                </div>
                
            </div>
        </div>
        @endif
      </section>
@endsection