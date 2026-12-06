@extends('front.include.master')

@section('content')
<style>
    .moderWay a {
   overflow: hidden;
   text-overflow: ellipsis;
   display: -webkit-box;
   -webkit-line-clamp: 2;
           line-clamp: 2; 
   -webkit-box-orient: vertical;
}
@media only screen and (max-width: 600px) {
  h1 .bt_bb_headline_content {font-size:28px; }
}
</style>
<section class="sub-header-main-amwd-section" style="background:linear-gradient(0deg, rgba(0,0,0,.5), rgba(0,0,0,.5)), url({{ URL::asset('front/images/sub-header/location.jpg') }});    
	 background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
	 min-height: 100%;
	 background-position: 50% 0px;">

    <div class="container bt_bb_port port">

        <h1><span class="bt_bb_headline_content"><span>Locations</span></span></h1>

    </div>

</section>
<!--Breadcrumb section ends-->

<div class="service-main">
   <section class="services-page">
      <div class="container">
         <div class="row">
            @if(count($city)>0)
                @foreach ($city as $k => $key)
                <div class="col-md-3 col-sm-12">
                   <div class="service-page-top-sec">
                       <a href="{{url('properties-in-'.$key->slug)}}">
                      <img class="services-page-icon" src="{{ url('uploads/city/'.$key->image) }}" alt="{{$key->title}}" width="100%">
                      <div>
                         <h3 class="services-page-icon-tittle">{{$key->title}}</h3>
                      </div>
                      </a>
                   </div>
                </div>
                @endforeach
            @else
                <div class="col-md-12 col-sm-12">
                    <div class="service-page-top-sec"><h3 class="services-page-icon-tittle">City not available</h3></div>
                </div>
            @endif
         </div>
      </div>
   </section>
   <!-- Main -->
</div>

@if(!empty($page_data->description))
<section class="sticy-stop">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="newarea-list">
               <div class="about-listing">
                  <h2>Overview</h2>
                  <p>{!! $page_data->description !!}</p>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endif
@endsection