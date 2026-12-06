@extends('front.include.master')

@section('content')
<!--Breadcrumb section starts-->
<style>
.smallFont {
    font-size: 13px !important;
    color: #767575 !important;
    font-family: sans-serif !important;
}

.widget_heading {
    font-size: 21px !important;
    font-family: sans-serif !important;
}

.quick-search .form-control {
    border: 1px solid;
    border-color: #efefef;
    font-size: 15px !important;
    color: #484848;
    padding: 0 15px;
}

.btn.btn-primary {
    background-color: #aa8453;
    color: #fff;
}
</style>
<section>
    <div class="ProDclstSwn project-header">
        <div class="ProdctLstBnnrSwvr LndHeadr">
            <video class="video1" autoplay="" muted="" id="video-bg" loop="true">
                <source src="{{ URL::asset('assets/front/videos/commercial.mp4') }}" type="video/mp4" />
            </video>
        </div>
        <div class="PrJcrLsemn">
            <h1>Projects Details</h1>
        </div>
    </div>
</section>
<!--Breadcrumb section ends-->
<div class="terms-section">
    <div class="container" style="min-width: 1300px;">
        <div class="row">
            <div class="col-md-8 order-xl-1">
                <div class="property-overview border summary rounded bg-white p-30 mb-30">
                    @if(count(get_property_images($property->id))>0)
                    <div class="row">
                        <div class="col-md-12">
                            <div id="single-property" style="width:1200px; height:600px; margin:0 auto 30px;">
                                <!-- Slide 1-->
                                @foreach (get_property_images($property->id) as $img_k => $img_v)
                                <div class="ls-slide"
                                    data-ls="duration:7500; transition2d:5; kenburnszoom:in; kenburnsscale:1.2;"> <img
                                        width="1920" height="1280" src="{{ url('uploads/property/'.$img_v->image) }}"
                                        class="ls-bg" alt="" /> </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="row mb-4">

                        <div class="col-auto col-md-7">
                            <div class="post-meta font-small text-uppercase list-color-primary">
                                <i class="fa fa-building"></i> <span>{{$property->type}}</span>
                            </div>
                            <h4 class="listing-title">{{$property->title}}</h4>
                            <span class="listing-location"><i class="fa fa-map-marker list-color-primary"></i>
                                {{$property->location_name}}, {{$property->city_name}}</span>
                            <br><a class="d-block text-light hover-text-primary font-small mb-2 smallFont">( 100 People
                                Recommended )</a>
                        </div>
                        <div class="col-auto ms-auto xs-m-0 text-end xs-text-start pb-4 col-md-3 pull-right">
                            <span class="listing-price">{{$property->price}}<small class="smallFont">( Price Only
                                    )</small></span>
                            <span
                                class="text-white font-mini px-2 rounded product-status ms-auto xs-m-0 py-1 bg-primary"><i
                                    class="fa fa-check"></i> Available</span>
                        </div>
                        <div class="col-md-12">
                            <!--<div class="product-offers mt-2">
                                <ul class="product-offers-list">
                                    <li class="product-offer-item"><i
                                            class='fa fa-tag list-color-primary'></i>&nbsp;&nbsp;&nbsp;<strong>Professional
                                            Consultants - </strong> We provide in-depth property &amp; financial
                                        analysis based on your desires.</li>
                                    <li class="product-offer-item"><i
                                            class='fa fa-tag list-color-primary'></i>&nbsp;&nbsp;&nbsp;<strong>Hassle-Free
                                            Process - </strong> We help you save your time and skip the hectic process
                                        of the property-buying journey</li>
                                    <li class="product-offer-item"><i
                                            class='fa fa-tag list-color-primary'></i>&nbsp;&nbsp;&nbsp;<strong>Trusted
                                            by 25,500+ Clients - </strong> We help you make informed realty decisions
                                        and present the market's best properties.</li>
                                </ul>
                            </div>-->


                            <hr>
                            <div class="mt-2">
                                <ul class="list-three-fold-width d-table" style="width: 100%;">
                                    <li style="width: 25% !important;"><span class="font-500">Area:</span>
                                        {{$property->area}}</li>
                                    <li style="width: 50% !important;"><span class="font-500">Project RERA Reg:</span>
                                        {{$property->rera_reg}}</li>
                                    <li style="width: 25% !important;"><span class="font-500">Builder:</span>
                                        {{$property->builder}}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row row-cols-1">
                        <div class="col pro_detail">
                            <h5 class="mb-3">Description</h5>
                            <p>{!! $property->overview !!}</p>
                        </div>
                    </div>
                </div>
                @if(!empty($property->amenities))
                @php
                $amenities = (!empty($property->amenities))?explode(',', $property->amenities):array();
                $amenities = get_property_amenities($amenities);
                @endphp
                <div class="property-overview border rounded bg-white p-30 mb-30">
                    <div class="row row-cols-1">
                        <div class="col pro_detail">
                            <h5 class="mb-3">Property Features</h5>
                            <ul class="list-three-fold-width list-style-tick1 feature_font">
                                @foreach ($amenities as $ak => $av)
                                <li><i class="fa fa-check"></i> {{$av->title}}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                @if(!empty($property->map_url))
                     <div class="property-overview border rounded bg-white p-30 mb-30">
                    <div class="row row-cols-1">
                        
                        <div class="col pro_detail">
                            <h5 class="mb-3">Location Map</h5>
                            <iframe src="{{$property->map_url}}" width="100%" height="350" style="border:0; height:350px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
                @endif
                @if(!empty($property->key_highlights))
                @php
                $key_highlights = (!empty($property->key_highlights))?explode(',', $property->key_highlights):array();
                @endphp
                <div class="property-overview border rounded bg-white p-30 mb-30">
                    <div class="row row-cols-1">
                        <div class="col pro_detail">
                            <h5 class="mb-3">Property Highlights</h5>
                            <div class="table-striped overflow-x-scroll pb-2">
                                <table class="w-100">
                                    <tbody>
                                        @foreach ($key_highlights as $l_v)
                                        <tr>
                                            <td>{{$l_v}}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endif



            </div>
            <div class="col-md-4 order-xl-2">
                <!-- Message Form -->
                <div class="widget widget_contact bg-white border p-30 shadow-one rounded mb-30">
                    <h5 class="mb-4 widget_heading">Search Property</h5>
                    <form class="quick-search form-icon-right" method="get" action="{{url('property-search')}}">
                        <div class="form-row">
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <select class="form-control" name="type">
                                        <option value="">Select Property Type</option>
                                        @foreach(get_property_type() as $tv)
                                        <option value="{{$tv->title}}">{{$tv->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <select title="Select City" class="form-control" name="city">
                                        <option value="">Select City</option>
                                        @foreach(get_city() as $tc)
                                        <option value="{{$tc->id}}">{{$tc->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <select class="form-control" name="budget">
                                        <option value="">Any Price</option>
                                        <option value="2000000-5000000">₹ 20 Lac to ₹ 50 Lac</option>
                                        <option value="5000000-7000000">₹ 50 Lac to ₹ 70 Lac</option>
                                        <option value="7000000-10000000">₹ 70 Lac to ₹ 1 Crore</option>
                                        <option value="10000000-50000000">₹ 1 Crore to ₹ 5 Crore</option>
                                        <option value="50000000-100000000">₹ 5 Crore to ₹ 10 Crore</option>
                                        <option value="100000000-150000000">₹ 10 Crore to ₹ 15 Crore</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <input name="q" type="text" placeholder="Enter Keywords..." value=""
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <button class="btn btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Message Form -->
                <div class="widget widget_contact bg-white border p-30 shadow-one rounded mb-30">
                    <h5 class="mb-4 widget_heading">Contact Our Real Estate Experts</h5>
                    <form class="quick-search form-icon-right" action={{ url('send-mail') }} method="post" enctype="multipart/form-data">
                            @csrf
                                <input type="hidden" name="redirect_url" value="property/{{$property->slug}}">
                                <input type="hidden" name="source" value="Property Details">
                                <input type="hidden" name="subject" value="{{$property->title}}">
                        <div class="form-row">
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <input type="text" class="form-control" name="phone" placeholder="Phone Number" required>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                </div>
                            </div>
                            <div class="col-12 mb-10">
                                <div class="form-group mb-0">
                                    <textarea class="form-control" name="message" placeholder="Message" rows="10"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <button class="btn btn-primary w-100">Send Message</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                @php
                $similar_property = getSimilarProperty($property->city,$property->location);
                @endphp
                @if(count($similar_property)>0)
                <!--============== Recent Property Widget Start ==============-->
                <div class="widget widget_recent_property bg-white border p-30 shadow-one rounded mb-30">
                    <h5 class="text-secondary mb-4 widget_heading">Similar Property</h5>
                    <ul>
                        @foreach ($similar_property as $k => $key)
                        <li>
                            <a href="{{url('property-detail/'.$key->slug)}}"><img
                                    src="{{ url('uploads/property/'.$key->image) }}" alt="Image Not Found!"></a>
                            <div class="thumb-body">
                                <h6 class="listing-title"><a
                                        href="{{url('property-detail/'.$key->slug)}}">{{\Illuminate\Support\Str::limit($key->title, $limit = 22, $end = '...')}}</a>
                                </h6>
                                <span class="listing-price">{{$key->price}}</small></span>
                                <ul class="d-flex quantity font-fifteen">
                                    <li title="Area"><span><i class="fas fa-map-marker-alt"></i>
                                            {{$key->location_name}}, {{$key->city_name}}</li>

                                </ul>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <!--============== Recent Property Widget End ==============-->
                @endif
            </div>

        </div>
    </div>
</div>
@endsection