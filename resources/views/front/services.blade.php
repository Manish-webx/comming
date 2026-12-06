@extends('front.include.master')

@section('content')
      <!--Breadcrumb section starts-->
      <section class="sub-header-main-amwd-section" style="background:linear-gradient(0deg, rgba(0,0,0,.5), rgba(0,0,0,.5)), url({{ URL::asset('front/images/sub-header/services.jpg') }});   
         background-size: cover;
         background-position: center;
         background-repeat: no-repeat;
         ;
         ">
         <div class="container bt_bb_port port">
            <h1><span class="bt_bb_headline_content"><span>Services</span></span></h1>
         </div>
      </section>
      <!--Breadcrumb section ends-->
      <main>
        <!--About section starts-->
        @foreach ($services as $key)
        @if($loop->iteration % 2 != 0)
        <div class="about-section  about-page-section-space pt-130">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-md-12 ">
                        <div class="testimonial-video1">
                            <img src="{{ url('uploads/service/'.$key->image) }}" style="border-radius: 9px;">
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-12">
                        <div class="section-title v3">
                            <h2>{{$key->title}}</h2>
                        </div>
                        <div class="about-text res-box"><p>{!! $key->description !!}</p></div>
                    </div>
                </div>
                
            </div>
        </div>
        @else 
        <div class="promo-section pt-120 v2">
            <div class="container">
                <div class="row">
                    
                    <div class="col-lg-7 col-md-12">
                        <div class="section-title v3">
                            <h2>{{$key->title}}</h2>
                        </div>
                        <div class="promo-text res-box">
                            <p>{!! $key->description !!}</p>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-12 ">
                        <div class="testimonial-video1">
                            <img src="{{ url('uploads/service/'.$key->image) }}" style="border-radius: 9px;">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        @endif
        @endforeach
        <!--About section ends-->
      </main>
@endsection