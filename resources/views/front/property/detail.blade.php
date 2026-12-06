@extends('front.include.master')

@section('content')
<style>
    .ProType {
    border: 1px solid #0abb0a;
    padding: 0 4px;
    line-height: 16px;
    border-radius: 3px;
    color: #0abb0a;
}
.project-title{
    font-size: 32px !important;
}
h1 .listing-loaction{
    font-size: 14px !important;
    letter-spacing: 0px !important;
    font-weight: 400 !important;
}
.tabHeading{
    font-size: 23px !important;
}
.pageTitleTop{
    font-size: 32px !important;
}
.priceBlock{ 
    letter-spacing: -2.0px !important;
    font-weight: 600 !important;
}
.customHeading{
    font-size: 17px;
    font-weight: 500;
    letter-spacing: -0.5px;
    font-family: "Rubik", sans-serif;
    margin-top: 0px;
    line-height: 1.2;
}
</style>
<!--Breadcrumb section starts-->
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/01.jpg') }});">
    <div class="container">
        <div class="row justify-content-center position-relative">
            <div class="col-lg-6 text-center">
                <div class="text-white pageTitleTop">{{$property->title}}</div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                        <li class="breadcrumb-item active">/ Project Details</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!--Breadcrumb section ends-->
<section class="space-ptb bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-9">
                <h1 class="project-title">{{$property->title}}
                <a class="listing-loaction text-dark mb-3 d-block"> <i class="fas fa-map-marker-alt pe-2 text-primary"></i> {{$property->location_name}}, {{$property->city_name}}</a>
                </h1>
                <div>
                     <span class="d-inline-block ms-0 ms-sm-3">{!! $property->short_overview !!}</span>
                </div>
                
                <ul class="list-unstyled listing-detail-meta mb-0 mt-4">
                    <li><a href="javascript:void(0);"><i class="far fa-bookmark"></i> Project RERA Reg : {{$property->rera_reg}}</span></a></li>
                    <li><a href="javascript:void(0);"><i class="fas fa-square-o"></i> Area : {{$property->area}}</a></li>
                    <li><a href="javascript:void(0);"><i class="fas fa-building"></i> {{$property->pro_status}}</a></li>
                    <li><a href="javascript:void(0);"><i class="fas fa-building"></i> Price Per Sq.ft. : {{$property->price_sqft}}</a></li>
                    

                </ul>
            </div>
            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                <a class="btn btn-success" href="javascript:void(0);"> {{$property->type}} </a>
                <div class="h2 d-block my-2 text-primary priceBlock"> ₹ {{$property->price}}</div>
                <span>( 172 People Recommended )</span>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="listing-detail-page">
                    <div class="listing-detail-box mb-3">
                        @if(count(get_property_images($property->id))>0)
                        <div class="slider-slick">
                            <div class="slider slider-for popup-gallery">
                                @foreach (get_property_images($property->id) as $img_k => $img_v)
                                <a href="{{ url('uploads/property/'.$img_v->image) }}" class="portfolio-img">
                                    <img class="img-fluid" src="{{ url('uploads/property/'.$img_v->image) }}" alt="{{$img_v->img_alt}}">
                                </a>
                                @endforeach
                            </div>
                            <div class="slider slider-nav d-none d-sm-block">
                                @foreach (get_property_images($property->id) as $img_k => $img_v)
                                <img class="img-fluid" src="{{ url('uploads/property/'.$img_v->image) }}" alt="{{$img_v->img_alt}}">
                                @endforeach
                            </div>
                        </div>
                        @endif
                        <div class="mt-sm-4 mt-0">
                            <div class="detail-title">
                                <div class="customHeading">{{$property->title}} - Overview</div>
                            </div>
                            <p>{!! $property->overview !!}</p>
                        </div>
                    </div>
                    @if(!empty($property->amenities))
                    @php
                    $amenities = (!empty($property->amenities))?explode(',', $property->amenities):array();
                    $amenities = get_property_amenities($amenities);
                    @endphp
                    <div class="listing-detail-box mb-3">
                        <div class="detail-title">
                            <h2 class="tabHeading">{{$property->title}} Amenities</h2>
                        </div>
                        <div class="row">

                            @foreach ($amenities as $ak => $av)
                            <div class="col-lg-4">
                                <ul class="list-unstyled mb-lg-0 mb-3" style="padding: 0px;">
                                    <li><i class="far fa-check-circle text-secondary me-2"></i> {{$av->title}}</li>
                                </ul>
                            </div>
                            @endforeach


                        </div>
                    </div>
                    @endif
                    @if(!empty($property->key_highlights))
                    @php
                    $key_highlights = (!empty($property->key_highlights))?explode(',', $property->key_highlights):array();
                    @endphp
                    <div class="listing-detail-box mb-3">
                        <div class="detail-title">
                            <h4 class="tabHeading">{{$property->title}} Highlights</h4>
                        </div>
                        <div class="row">

                            @foreach ($key_highlights as $l_v)
                            <div class="col-lg-6">
                                <ul class="list-unstyled mb-lg-0 mb-3" style="padding: 0px;">
                                    <li><i class="far fa-check-circle text-secondary me-2"></i> {{$l_v}}</li>
                                </ul>
                            </div>
                            @endforeach


                        </div>
                    </div>
                    
                    @if(count($sitePlan)>0)
                    <div class="listing-detail-box mb-3 floor_plan_section">
                        <div class="detail-title"> 
                            <h4 class="tabHeading">{{$property->title}} Floor Plan </h4>
                        </div>
                        <div class="row floor_content">
                        @foreach ($sitePlan as $key)
                           <div class="col-xl-6  col-lg-6 col-6 mt-3">
                            <div class="contentBox">
                              <a href="#" class="with-caption image-link" title="Master Plan">
                                <img src="{{url('uploads/site_plan/'.$key->image)}}" alt="{{$key->img_alt}}" class="img-fluid gallery-img" width="418px" height="235px">
                              </a>
                              <div class="PlanTitle">{{$key->title}}</div>
                            </div>
                          </div>
                        @endforeach
                        </div>
                    </div>
                    @endif
                    
                    @if(!empty($property->location_advantage))
                    @endif
                    @php
                    $location_advantage = (!empty($property->location_advantage))?explode(',', $property->location_advantage):array();
                    @endphp
                    <div class="listing-detail-box mb-3">
                        <div class="detail-title">
                            <h2 class="tabHeading">{{$property->title}} Location Advantage</h2>
                        </div>
                        <div class="row">

                            @foreach ($location_advantage as $l_v)
                            <div class="col-lg-12">
                                <ul class="list-unstyled mb-lg-0 mb-3" style="padding: 0px;">
                                    <li><i class="far fa-check-circle text-secondary me-2"></i> {{$l_v}}</li>
                                </ul>
                            </div>
                            @endforeach


                        </div>
                    </div>
                    @endif
                    @if(!empty($property->map_url))
                    <div class="listing-detail-box mb-3">
                        <div class="detail-title">
                            <h5 class="tabHeading">{{$property->title}} Location </h5>
                        </div>
                        <iframe style="width: 100%; height: 300px;" src="{{$property->map_url}}"></iframe>
                    </div>
                    @endif

                    @php
                        $property_faq = get_property_que_ans($property->id);
                    @endphp
                    @if(!empty($property_faq))
                    <div class="listing-detail-box mb-3">
                        <div class="detail-title">
                            <h6 class="tabHeading">{{$property->title}} Related Question</h6>
                        </div>
                        <div class="row">

                            @foreach ($property_faq as $ak => $av)
                            <div class="col-lg-12" style="margin-bottom:3px;">
                            
                                
                                <div class="accordion-style-2" id="accordion-{{$av->id}}">
          <div class="card">
            <div class="card-header" id="headingfive">
              <div class="accordion-title mb-0">
              <button class="btn btn-link d-flex ms-auto align-items-center collapsed" data-bs-toggle="collapse" data-bs-target="#collapsefive{{$av->id}}" aria-expanded="false" aria-controls="collapsefive">
              {{$av->question}}  <i class="fas fa-chevron-down fa-xs"></i> </button>
              </div>
            </div>
            <div id="collapsefive{{$av->id}}" class="collapse accordion-content" aria-labelledby="headingfive" data-bs-parent="#accordion-{{$av->id}}">
              <div class="card-body">
                <p >{{$av->answer}}</p>
              </div>
            </div>
          </div>
        </div>
                            </div>
                            @endforeach


                        </div>
                    </div>
                    @endif

                </div>
            </div>
            <div class="col-lg-4">
                <div class="sidebar mb-0">
                    <div class="widget">
                        <div class="widget-title bg-primary">
                            <div class="text-white mb-0 customHeading"> <i class="fa fa-search"></i> Search Property </div>
                        </div>
                        <div class="widget-content">
                            <div class="pb-3">
                                <form class="quick-search form-icon-right" method="get" action="{{url('property-search')}}">
                                    <div class="collapse show" id="filters">
                                        <div class="form-group mb-2 datetimepickers">
                                            <select class="form-control" name="type">
                                                <option value="">Select Property Type</option>
                                                @foreach(get_property_type() as $tv)
                                                <option value="{{$tv->title}}">{{$tv->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group mb-2 datetimepickers">
                                            <select title="Select City" class="form-control" name="city">
                                                <option value="">Select City</option>
                                                @foreach(get_city() as $tc)
                                                <option value="{{$tc->id}}">{{$tc->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group mb-2 select-border">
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
                                        <div class="form-group mb-2 select-border">
                                            <input name="q" type="text" placeholder="Enter Keywords..." value="" class="form-control">
                                        </div>
                                        <button class="btn btn-primary w-100" type="submit"> Search </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    @if(count($unitPrice)>0)
                    <div class="widget">
                        <div class="widget-title bg-primary">
                            <div class="text-white mb-0 customHeading"> <i class="fa fa-wpforms"></i> Property Price Details </div>
                        </div>
                        <div class="widget-content" style="padding: 5px;">
                            <div class="pb-3">
                                <form class="quick-search form-icon-right" method="get" action="{{url('property-search')}}">
                                    <div class="collapse show" id="filters">
                                        <table class="table" style="border: 1px solid #ddd;">
                                            <thead>
                                                <tr style="    background: #f0ebe1;">
                                                    <th><b>Unit Type</b></th>
                                                    <th><b>Area</b></th>
                                                    <th><b>Price*</b></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($unitPrice as $key)
                                                <tr>
                                                    <td>{{$key->unit_type}}</td>
                                                    <td>{{$key->unit_area}}</td>
                                                    <td>{{$key->unit_price}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                </table>
                                        
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(!empty($property->payment_plan))
                    <div class="widget">
                        <div class="widget-title bg-primary">
                            <div class="text-white mb-0 customHeading"> <i class="fa fa-wpforms"></i> Property Payment Plan </div>
                        </div>
                        <div class="widget-content" style="padding: 5px;">
                            <div class="pb-3">
                                <form class="quick-search form-icon-right" method="get" action="{{url('property-search')}}">
                                    <div class="collapse show" id="filters">
                                        <p style="color:#000;"> {!! $property->payment_plan !!}</p>
                                
                                        
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="widget">
                        <div class="widget-title bg-primary">
                            <div class="text-white mb-0 customHeading"> <i class="fab fa-wpforms"></i> Contact Our Real Estate Experts
                            </div>
                        </div>
                        <div class="widget-content">
                            <form class="quick-search form-icon-right" action={{ url('send-mail') }} method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="redirect_url" value="property/{{$property->slug}}">
                                <input type="hidden" name="source" value="Property Details">
                                <input type="hidden" name="subject" value="{{$property->title}}">
                                <div class="form-row">
                                    <div class="col-12 mb-10">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-10">
                                        <div class="form-group mb-2">
                                            <input type="text" class="form-control" name="phone" placeholder="Phone Number" required>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-10">
                                        <div class="form-group mb-2">
                                            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-10">
                                        <div class="form-group mb-2">
                                            <textarea class="form-control" name="message" placeholder="Message" rows="10"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-2">
                                            <button class="btn btn-primary w-100">Send Message</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @php
                    $similar_property = getSimilarProperty($property->city,$property->location);
                    @endphp
                    @if(count($similar_property)>0)
                    <div class="widget">
                        <div class="widget-title bg-primary">
                            <div class="text-white mb-0 customHeading"> <i class="fas fa-list-ul"></i> Recently listing</div>
                        </div>
                        <div class="widget-content">
                            @foreach ($similar_property as $k => $key)
                            <div class="recent-list-item d-flex mb-3">
                                <img class="img-fluid w-25" src="{{ url('uploads/property/'.$key->image) }}" alt="{{$key->img_alt}}">
                                <div class="recent-list-item-info ms-3">
                                    <a class="address text-dark mb-2 d-block" href="{{url('property-detail/'.$key->slug)}}">{{\Illuminate\Support\Str::limit($key->title, $limit = 22, $end = '...')}}</a>
                                    <span class="text-primary" style="color: #413e3e !important; font-size: 14px;">₹ {{$key->price}}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
<span class="blog-sidebar">
                    <div class="widget">
                  <div class="widget-title bg-primary">
                     <div class="mb-0 text-white customHeading"><i class="far fa-envelope"></i> Social Share</div>
                  </div>
                  <div class="widget-content">
                     <div class="social">
                        <ul class="list-unstyled">
                           <li class="facebook">
                              <a href="https://www.facebook.com/sharer/sharer.php?u={{url('property-detail/'.$property->slug)}}" target="_blank"> <i class="fab fa-facebook-f me-3"></i>Facebook</a>
                           </li>
                           <li class="twitter">
                              <a href="https://twitter.com/intent/tweet?text={{url('property-detail/'.$property->slug)}}" target="_blank"> <i class="fab fa-twitter me-3"></i>twitter</a>
                           </li>
                           <li class="linkedIn">
                              <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('property-detail/'.$property->slug)}}" target="_blank"> <i class="fab fa-linkedin-in me-3"></i>linkedIn</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               
                <div class="widget">
                  <div class="widget-title bg-primary">
                     <div class="mb-0 text-white customHeading"><i class="fa fa-cloud-download-alt"></i> Download Brochure</div>
                  </div>
                  <div class="widget-content">
                     <div class="social">
                        <ul class="list-unstyled">
                           <li class="facebook">
                                @if($property->brochure) 
                                    <a href="{{url('uploads/property/'.$property->brochure)}}" target="_blank"> <i class="fa fa-download me-3"></i>Download Brochure</a>
                                @else
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"> <i class="fa fa-download me-3"></i>Download Brochure</a>
                                @endif
                           </li>
                          
                        </ul>
                     </div>
                  </div>
               </div>
</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection