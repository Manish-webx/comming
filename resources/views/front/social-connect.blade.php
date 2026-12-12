@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white"> Social Connect</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Social Connect</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<!--Breadcrumb section ends-->

<style>
    .custumIcon{
        color: #f9ca43;
    }
    .section-title .customh2{
        color: #000;
        font-size: 24px;
        text-transform: capitalize;
        font-weight: 400;
        letter-spacing: normal;
    }
    .testimonial-video1 {
    padding: 10px;
    border: 1px solid #f2f2f2;
    border-radius: 10px;
    box-shadow: 1px 1px 2px 3px #f2f2f2;
}
.testimonial-video1 img {
    width: 100%;
}
</style>
<!--Breadcrumb section ends-->
<section class="space-pb" style="margin-top: 50px;">
   <div class="container">
      <div class="row"> 
         <div class="col-md-12">
        <div class="section-title mb-4">
            <h2>CSR - Corporate Social Responsibility</h2>
        </div>
        @foreach ($services as $key)
        
                <div class="row" style="margin-bottom: 10px;">
                    <div class="col-lg-3">
                        <div class="testimonial-video1">
                            <img src="{{ url('uploads/socialconnect/'.$key->image) }}" alt="{{$key->img_alt}}" style="border-radius: 9px;">
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="section-title" style="margin-bottom: 25px;">
                            <h3 class="customh2">{{$key->title}}</h3>
                        </div>
                        <div class="about-text res-box"><p>{!! $key->description !!}</p><br>
                        <ul class="post-meta" style="list-style: none; padding-left: 0px;">
                            <li style="color: #818080; font-size: 15px;"><i class="custumIcon fa fa-user-md"></i> School Name - SNJJ</li>
                            <li style="color: #818080; font-size: 15px;">Sonika Durga Shakti police  &nbsp;&nbsp;&nbsp;&nbsp; <i class="custumIcon fa fa-calendar-check-o"></i> Gupta secretary RED CROSS</li>
                        </ul>
                        </div>
                    </div>
                
        </div>
        @endforeach
        <!--About section ends-->
        </div>
      </div>
   </div>
</section>
@endsection