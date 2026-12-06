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

    .list_detail span a:hover {
    color: #fff;
    background: #a17308;
}
.list_detail span a {
    font-size: 14px;
    font-weight: bold;
    float: right;
    color: #fff;
    background: #b49141 !important;
    text-decoration: none;
    line-height: 16px !important;
    padding: 7px 17px;
    border-radius: 3px;
    position: relative;
    background: #F4F2F1;
}
.list-details-section h4 { margin-bottom:0px; }
.property-location p{ font-size:13px; }
.trending-bottom { margin-top: 16px; }
.xs-margin {
    padding-left: 20px;
}
.moreLocation {
  display: none;
}
@media only screen and (max-width: 600px) {
  h1 .bt_bb_headline_content {font-size:28px; }
}
</style>
<section class="sub-header-main-amwd-section" style="background:linear-gradient(0deg, rgba(0,0,0,.5), rgba(0,0,0,.5)), url({{ URL::asset('front/images/sub-header/'.$banner) }});    
	 background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
	 min-height: 100%;
	 background-position: 50% 0px;">

    <div class="container bt_bb_port port">

        <h1><span class="bt_bb_headline_content "><span>{{($type=='sco')?"SCO":ucfirst($type)}}</span></span></h1>

    </div>

</section>
<!--Breadcrumb section ends-->
<main>
    <div class="list-details-section section-padding add_list pt-90 ">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-tabs list-details-tab">
                        <li class="nav-item active">
                            <a data-toggle="tab" href="#all_property" class="active show">{{($type=='sco')?"SCO":ucfirst($type)}} Property</a>
                        </li>
                    </ul>
                    <div class="tab-content my-30 add_list_content">
                        <div class="" id="all_property">
                            <div class="row">

                                @if(count($property)>0)
                                @foreach ($property as $k => $key)
                                <!-- Property -->
                                <div class="col-xl-4 col-md-6 col-sm-12">
                                    <div class="single-property-box">
                                        <div class="property-item">
                                            <a class="property-img" href="{{url('properties/'.$key->slug)}}"><img src="{{ url('uploads/property/'.$key->image) }}" alt="{{$key->img_alt}}" style="max-height:253px;">
                                            </a>
                                            <ul class="feature_text">
                                                <li class="feature_cb"><span> {{$key->type}}</span></li>
                                                <li class="feature_or"><span> {{$key->pro_status}}</span></li>
                                            </ul>
                                            <div class="property-author-wrap">

                                                <ul class="save-btn">
                                                    <li data-toggle="tooltip" data-placement="top" title="" data-original-title="Photos"><a href=".photo-gallery{{$key->id}}" class="btn-gallery"><i class="lnr lnr-camera"></i></a></li>
                                                    <li data-toggle="tooltip" data-placement="top" title="" data-original-title="Call For Enquiry"><a href="tel:1800 3002 9797"><i class="fas fa-phone"></i></a></li>
                                                </ul>
                                                @if(count(get_property_images($key->id))>0)
                                          <div class="hidden photo-gallery{{$key->id}}">
                                             @foreach (get_property_images($key->id) as $img_k => $img_v)
                                             <a href="{{ url('uploads/property/'.$img_v->image) }}"></a>
                                             @endforeach
                                          </div>
                                          @endif
                                            </div>
                                        </div>
                                        <div class="property-title-box">
                                            <h4 class="moderWay"><a href="{{url('properties/'.$key->slug)}}">{{$key->title}}</a></h4>
                                            <div class="property-location">
                                                <p><span><strong>By {{$key->builder_name}}</strong></span></p>
                                            </div>
                                            <div class="property-location">
                                                <p>{{$key->location_name}}, {{$key->city_name}}</p>
                                            </div>
                                            <div class="property-location">
                                                <p>{{$key->area}}</p>
                                            </div>
                                            
                                            <div class="trending-bottom ">
                                                <div class="trend-left float-left">
                                                    <p><strong>₹{{$key->price}}</strong></p>
                                                </div>
                                                <div class="trend-right float-right list_detail">
                                                    <div class="trend-open">
                                                        <span><a href="{{url('properties/'.$key->slug)}}" class="enqbtn">View Details</a></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @endforeach
                                @else
                                <div class="amwd-project-sec-main-border">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div style="padding:10px;">Property not available</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="tab-pane fade" id="for_rent">
                                    <div class="row">
                                    </div>
                                </div>
                            </div>
                            @if ($property->hasPages())
                            <!--pagination starts-->
                            <div class="post-nav nav-res pt-50  ">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2  col-xs-12 ">
                                        <div class="page-num text-center">
                                            {{ $property->withQueryString()->links('pagination.custom') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--pagination ends-->
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

</main>

@if(!empty($page_data->description))
<section class="sticy-stop" style="margin-top:0px;">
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

@php
    $top_location = get_location_by_city($city->id);
@endphp
@if(count($top_location)>0)
<section class="sticy-stop" style="margin-top:0px;">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="newarea-list">
               <div class="about-listing">
                  <h2>Top Locality In {{ucfirst($city->title)}}</h2>
                  <div class="row">
                  <?php /*<ul class="amwd-list-20">
                    @foreach ($top_location as $tl_k => $tl_v)
                        <li style="display:inline-block; width:24.5%;">
                            <a href="{{url('property-in-'.$tl_v->slug)}}"><i class="fa fa-map-marker-alt" aria-hidden="true"></i> <span>Property In {{$tl_v->title}}</span> </a>
                        </li>
                    @endforeach
                  </ul> */ ?>
                   @foreach ($top_location as $tl_k => $tl_v)
                        <div class="col-xl-3 col-md-6 col-sm-12 xs-margin @if($tl_k>11) moreLocation @endif">
                            <a href="{{url('property-in-'.$tl_v->slug)}}"><i class="fa fa-map-marker-alt" aria-hidden="true"></i> <span><strong>Property In {{$tl_v->title}}</strong></span> </a>
                        </div>
                    @endforeach
               </div>
                
               </div>
               <div class="list_detail" style="margin-top: 30px;">
                    <center><span><a style="float: initial; " class="moreless-button">View More</a></span></center>
                </div>
            </div>
           
                   
                
         </div>
      </div>
   </div>
</section>
@endif

@endsection