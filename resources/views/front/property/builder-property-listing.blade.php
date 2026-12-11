@extends('front.include.master')

@section('content')
<style>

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
.mortgage-group input {
    color: #000;
}
</style>
<div class="breadcrumb-section bg-h" style="background-image: url({{ URL::asset('front/images/sub-header/blog.jpg') }})">
    <div class="overlay op-5"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <div class="breadcrumb-menu">
                    <h2>Developer Profile</h2>
                    <span><a href="index.html">Home</a></span>
                    <span>Developer Profile</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Breadcrumb section ends-->

<main>
    <!--Listing Filter starts-->
    <div class="filter-wrapper style1">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 order-xl-12 order-xl-2 order-1">
                    <div class="agent-details-wrapper">
                        <div class="row mb-50">
                            <div class="col-lg-5 col-md-6 col-sm-5">
                                <img src="{{ url('uploads/builder/'.$builder->image) }}" alt="{{$builder->img_alt}}" class="img-responsive">
                            </div>
                            <div class="col-lg-7 col-md-6 col-sm-7">
                                <div class="agent-details">
                                    <h1 class="h3">{{$builder->title}}</h1>
                                    <ul class="address-list">
                                        <li><span>Location: </span> {{$builder->location}}</li>
                                        <li><span>Mobile:</span> {{$builder->mobile}}</li>
                                        <li><span>Email:</span> {{$builder->email}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="agent-bio">
                                    <h3>About {{$builder->title}}</h3>
                                    <div>{!! $builder->description !!}</div>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <h3>Our Properties</h3>
                                <div class="agent-listings">



                                    <div class="tab-content my-30 add_list_content">
                                        <div class="tab-pane fade1 active show" id="all_property">
                                            <div class="row">
                                                @if(count($property)>0)
                                                @foreach ($property as $k => $key)
                                                <!-- Property -->
                                                <div class="col-xl-6 col-md-6 col-sm-12">
                                                    <div class="single-property-box">
                                                        <div class="property-item">
                                                            <a class="property-img" href="{{url('properties/'.$key->slug)}}"><img src="{{ url('uploads/property/'.$key->image) }}" alt="#">
                                                            </a>
                                                            <ul class="feature_text">
                                                                <li class="feature_cb"><span> {{$key->type}}</span></li>
                                                                <li class="feature_or"><span>{{$key->pro_status}}</span></li>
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












                                                <!-- Property -->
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
                                        </div>




                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 order-xl-12 order-xl-1 order-2 " style="height: auto; position: relative; margin-top:10px;">
                    <!--Sidebar starts-->
                    <div id="list-sidebar" class="listing-sidebar is-affixed">
               <div class="inner-wrapper-sticky">
                  <div class="widget mortgage-widget">
                            <h3 class="widget-title"><span class="amwd-floating-phone phone"><i class="fa fa-envelope"></i></span> Contact our Real Estate Experts</h3>
                            <form class="myForm" action={{ url('send-mail') }} method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="redirect_url" value="builder/{{$builder->slug}}">
                                <input type="hidden" name="source" value="Builder Detail Details">
                                <input type="hidden" name="subject" value="{{$builder->title}}">
                                <div class="mortgage-group">

                                    <input class="mortgage-field" type="text" name="name" placeholder="Enter Name" required>
                                </div>
                                <div class="mortgage-group">

                                    <input class="mortgage-field" type="email" name="email" placeholder="Email Id" required>
                                </div>
                                <div class="mortgage-group">

                                    <input class="mortgage-field" type="number" name="phone" placeholder="Phone Number" data-parsley-required-message="Please enter valid phone no." minlength="10" maxlength="10" required>
                                </div>
                                <div class="mortgage-group">

                                    <input class="mortgage-field" type="text" name="city" placeholder="City" >
                                </div>
                                <div class="amwd-details-form-checked">
                                    <input type="checkbox" name="whatsapp_check" checked="">
                                    <label class="amwd-details-form-checked-whatsapp">Enable updates through <span><a target="_blank" style="color: #128c7e;" href="https://api.whatsapp.com/send/?phone=919992245213&amp;text=Hi! I'm Interested In Property"><i class="fab fa-whatsapp"></i> <strong>WhatsApp</strong></a></a></span></label>
                                </div>


                                <div class="mortgage-btn">
                                    <button type="submit" data-toggle="modal" data-target="#mortgage_result">Contact Now</button>
                                </div>
                            </form>
                        </div>
</div></div>







                    </div>
                    <!--Sidebar ends-->
                </div>
            </div>
        </div>
    </div>
    <!--Listing Filter ends-->
</main>
@endsection