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
                @php
$headings = [
    'commercial' => [
        'h1' => 'Explore Commercial Properties in Gurgaon & Delhi',
        'h2' => 'Find the Right Commercial Property for Your Business or Investment',
    ],
    'Shop Cum Office - SCO' => [
        'h1' => 'Explore SCO Projects in Gurgaon',
        'h2' => 'Shop Cum Office Spaces for Business and Investment',
    ],
    'residential' => [
        'h1' => 'Explore Residential Projects in Gurgaon',
        'h2' => 'Luxury Apartments for Sale in Gurgaon',
    ],
];
@endphp

<h1 class="text-white letterSpacing0">
    {{ $headings[$type]['h1'] ?? (!empty(request('q')) ? 'Properties for "' . request('q') . '" in Gurgaon & Delhi' : 'Properties in Gurgaon & Delhi') }}
</h1>

<h2 class="text-white lead customH2">
    {{ $headings[$type]['h2'] ?? 'Find Your Ideal Property' }}
</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active">/ {{ucfirst($type)}} Properties</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!--Breadcrumb section ends-->
<section class="space-ptb bg-light" style="padding: 30px 0;">
    <div class="container">
        <div class="row">

            <div class="col-lg-12 mt-4 mt-md-0">
            <div class="utf-main-search-box-area">
        <form method="get" action="{{url('property-search')}}" style="margin-bottom: 16px;">
            <div class="row with-forms">
                <div class="col-md-3 col-sm-4">
                    <select class="utf-chosen-select-single-item" name="type">
                        <option value="">Property Type</option>
                        @foreach(get_property_type() as $tv)
                        <option {{ (!empty($_GET['type']) && $_GET['type']==$tv->title) ? 'selected' : '' }} value="{{$tv->title}}">{{$tv->title}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-sm-4">
                    <select title="Select City" class="utf-chosen-select-single-item" name="city">
                        <option value="">Select City</option>
                        @foreach(get_city() as $tc)
                        <option {{ (!empty($_GET['city']) && $_GET['city']==$tc->id) ? 'selected' : '' }} value="{{$tc->id}}">{{$tc->title}}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Status -->
                <div class="col-md-2 col-sm-4">
                    <select class="utf-chosen-select-single-item" name="budget">
                        <option value="">Any Price</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='2000000-5000000') ? 'selected' : '' }} value="2000000-5000000">₹ 20 Lac to ₹ 50 Lac</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='5000000-7000000') ? 'selected' : '' }} value="5000000-7000000">₹ 50 Lac to ₹ 70 Lac</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='7000000-10000000') ? 'selected' : '' }} value="7000000-10000000">₹ 70 Lac to ₹ 1 Crore</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='10000000-50000000') ? 'selected' : '' }} value="10000000-50000000">₹ 1 Crore to ₹ 5 Crore</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='50000000-100000000') ? 'selected' : '' }} value="50000000-100000000">₹ 5 Crore to ₹ 10 Crore</option>
                        <option {{ (!empty($_GET['budget']) && $_GET['budget']=='100000000-150000000') ? 'selected' : '' }} value="100000000-150000000">₹ 10 Crore to ₹ 15 Crore</option>
                    </select>
                </div>

                <!-- Main Search Input -->
                <div class="col-md-4">
                    <div class="utf-main-search-input-item">
                        <input name="q" type="text" placeholder="Enter Keywords..." value="{{ (!empty($_GET['q'])) ?$_GET['q'] : '' }}" class="listing-search-input">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="utf-main-search-input-item">
                        <button class="button listing-srearch-btn"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
            </div>
                @if(count($property)>0)
                @foreach ($property as $k => $key)
                    <div class="col-lg-4 mb-4">
                        <div class="listing-item">
                            <div class="listing-image bg-overlay-half-bottom">
                                <a  href="{{url('property-detail/'.$key->slug)}}">
                                    <img class="img-fluid" src="{{ url('uploads/property/'.$key->image) }}" alt="{{$key->img_alt}}" width="376" height="250" style="max-height:250px;">
                                </a>
                                <div class="listing-quick-box">
                                    <a class="category pro_type"> {{$key->pro_status}}</a>
                                    <a class="category pro_status"> {{$key->pro_status}}</a>
                                    <a class="popup popup-single" href="{{ url('uploads/property/'.$key->image) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Zoom"> <i class="fas fa-search-plus"></i> </a>
                                </div>
                            </div>
                            <div class="listing-details">
                                <div class="listing-details-inner">
                                    <div class="listing-title">
                                        <h5><a href="{{url('property-detail/'.$key->slug)}}">{{$key->title}}</a></h5>
                                    </div>
                                    <p> <a class="listing-loaction" href="{{url('property-detail/'.$key->slug)}}"> <i class="fas fa-map-marker-alt"></i> {{$key->location_name}}, {{$key->city_name}}</a></p>
                                    <div class="listing-info">
                                        <span class="listing-price_2"><strong>₹{{$key->price}}</strong></span>
                                    </div>
                                </div>
                                <div class="listing-bottom1">

                                    <div class="listing-title">

                                        <span class="view-detisl"><a href="{{url('property-detail/'.$key->slug)}}"> View Details</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
    @else
    <center>
        <div style="padding:10px;">Property not available</div>
    </center>
    @endif

                </div>

            </div>
        </div>
    </div>
</section>



@if ($property->hasPages())
<div style="margin: 20px 0px;">
    <!--pagination starts-->
    <div class="post-nav nav-res pt-50  ">
        <div class="row">
            <center>
            <div class="col-md-12">
                
                <div class="page-num text-center">
                    {{ $property->withQueryString()->links('pagination.custom') }}
                </div>
                
            </div>
            </center>
        </div>
    </div>
    <!--pagination ends-->
</div>
@endif

@endsection