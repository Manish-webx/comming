@extends('front.include.master')

@section('content')
@php
  $property_type = get_property_type();
@endphp 
<style>
    .h1HomeHeading{
        font-size: 38px;
        font-weight: 400;
        letter-spacing: -2.2px;
    }
    .homeExperienceBlock{
        font-size: 58px;
        /*font-style: normal;
        font-weight: 300;*/
        letter-spacing: -2.2px;
    }
    .homeCustomh2{
        font-size: 38px;
        font-weight: 400;
        letter-spacing: -2.2px;
    }
    .faq-accordion .accordion-item {
   border: none;
   border-bottom: 1px solid rgba(180, 145, 65, 0.25);
   background: transparent;
}
.faq-accordion .accordion-button {
   font-family: "Rubik", sans-serif;
   font-weight: 500;
   font-size: 17px;
   color: #1a1a1a;
   background: transparent;
   box-shadow: none;
   padding: 20px 0;
}
.faq-accordion .accordion-button:not(.collapsed) {
   color: #b49141;
   background: transparent;
   box-shadow: none;
}
.faq-accordion .accordion-button::after {
   background-size: 1.1rem;
}
.faq-accordion .accordion-body {
   padding: 0 0 20px 0;
   color: #555;
   font-size: 15px;
   line-height: 1.7;
}

.media-body .customh4Tags{
        font-size: 11px;
    color: #fff;
    text-align: center;
    margin-top: 10px;
    letter-spacing: 0.50px;
    text-transform: uppercase;
    line-height: 23px;
}
.homeCustomh5{
        font-size: 22px;
    font-weight: 400;
    letter-spacing: -1.0px;
}
.homeCustomh6{
    font-size: 17px;
    font-weight: 500;
    letter-spacing: -0.5px;
}
.homeBanner {
    background-image: url('{{ url('assets/front/images/home-desktop-banner.jpeg') }}');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
}
.homeBanner .container {
    position: relative;
    z-index: 2;
}
@media (max-width: 767px) {
    .homeBanner {
        background-image: url('{{ url('assets/front/images/home-banner-mobile.webp') }}');
    }
}
</style>
<!--=================================
banner -->
<section class="banner h-100vh bg-holder bg-overlay-black-50 bg-overlay-half-top homeBanner">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="search-big mt-5">
          <form action="{{url('property-search')}}" id="home_form"  method="get">
            <a href="#"  onclick="document.getElementById('home_form').submit(); return false;">Search </a>
            <input type="text" class="form-control border-0 homeSearchInput" placeholder="Search your dream property" name="q" >
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<!--=================================
banner -->
<!--=================================
number section start -->
    
<section>
    <div class="container-fluid  why-choose-us">
    <div class="row">
        <div class="rr">
        <div class="why-choose-us-inner">
            <div class="row" style="margin-right: 0px;">
                <div class="col-lg-2 col-md-2 col-xs-6  col-sm-6 m-auto border-r wow_ fadeInLeft">
                    <div class="media service-info-2">
                        <div class="media-body">
                            <img src="{{url('assets/front/')}}/icon/0-prcnt.png" alt="zeo brokerage icon" width="30px">
                            <div class="customh4Tags"> Zero Brokerage Fees</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-xs-12 col-sm-6 border-r wow_ fadeInLeft">
                    <div class="media service-info-2">
                        <img src="{{url('assets/front/')}}/icon/lowest-price.png"  alt="lowest price icon" width="30px">
                        <div class="media-body">
                            <div class="customh4Tags">Transparent Pricing</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-xs-12 col-sm-6 border-r wow_ fadeInLeft">
                    <div class="media service-info-2">
                      <img src="{{url('assets/front/')}}/icon/market-analysis.png"  alt="market analysis icon" width="30px">
                        <div class="media-body">
                            <div class="customh4Tags"> Comparative Market Analysis</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-xs-12 col-sm-6 border-r wow_ fadeInLeft">
                    <div class="media service-info-2">
                    <img src="{{url('assets/front/')}}/icon/exclusive-inventory.png" alt="exclusive inventory icon" width="30px">
                        <div class="media-body">
                            <div class="customh4Tags"> Exclusive Inventory</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-xs-12 col-sm-6 border-r wow_ fadeInLeft">
                    <div class="media service-info-2">
                    <img src="{{url('assets/front/')}}/icon/project-site-visit.png" alt="site visit icon" width="30px">
                        <div class="media-body">
                            <div class="customh4Tags">Project Site Visits</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-xs-12 col-sm-6 wow_ fadeInRight">
                    <div class="media service-info-2">
                    <img src="{{url('assets/front/')}}/icon/post-sale.png" alt="post sale icon" width="30px">
                        <div class="media-body">
                            <div class="customh4Tags">Post Sales Services</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            </div>
    </div>
</div>
    </section>
        
<!--Real Estate Developers-->
<?php /*
<section class="py-4 border-bottom">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 mb-lg-0 mb-2">
        <div class="text-center mt-100">
          <h6 >Top Real Estate Developers</h6>
         
        </div>
      </div>
      <div class="col-lg-12">
      
      <div class="row justify-content-center">
         <div class="col-12">
            <div class="customer-logos slider">
         @foreach ($builder as $k => $key) 
    <div class="slide-in-right slide">
    <a href="{{url('property-search?builder='.$key->id)}}">  
    <img src="{{ url('uploads/builder/'.$key->image) }}"  alt="{{$key->title}}"  width="150"></a></div>
    @endforeach
    
  </div>
         </div>
      </div>
   
      </div>
    </div>
  </div>
</section>
*/ ?>
<!--Real Estate Developers-->

<!--=================================
Top Property Collections For You -->
<section class="space-ptb" style="background: #dddddd24;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title">
          <h1 align="center" class="h1HomeHeading">Top Property Collections For You</h1>
          <p class="text-center"> <span>Open Doors to Luxury with Coming Keys</span></p>
        </div>
      </div>
    </div>
    <div class="row">
      @if(!empty($property_type[0]->title))
      <div class="col-md-6 col-lg-4">
        <div class="location-item bg-holder bg-overlay-black-50 text-center" style="background-image: url({{url('uploads/type/'.$property_type[0]->image)}});" >
          <a class="position-relative" href="{{url('property/'.$property_type[0]->slug)}}">{{$property_type[0]->title}}</a>
          <a class="position-relative listing-list" href="{{url('property/'.$property_type[0]->slug)}}">View listing</a>
        </div>
      </div>
      @endif
      @if(!empty($property_type[1]->title))
      <div class="col-md-6 col-lg-3 mt-4 mt-md-0">
        <div class="location-item bg-holder bg-overlay-black-50 text-center" style="background-image: url({{url('uploads/type/'.$property_type[1]->image)}});" >
          <a class="position-relative" href="{{url('property/'.$property_type[1]->slug)}}">{{$property_type[1]->title}}</a>
          <a class="position-relative listing-list" href="{{url('property/'.$property_type[1]->slug)}}">View listing</a>
        </div>
      </div>
      @endif
      @if(!empty($property_type[2]->title))
      <div class="col-md-6 col-lg-5 mt-4 mt-lg-0">
        <div class="location-item bg-holder bg-overlay-black-50 text-center" style="background-image: url({{url('uploads/type/'.$property_type[2]->image)}});" >
          <a class="position-relative" href="{{url('property/'.$property_type[2]->slug)}}">{{$property_type[2]->title}}</a>
          <a class="position-relative listing-list" href="{{url('property/'.$property_type[2]->slug)}}">View listing</a>
        </div>
      </div>
      @endif
      @if(!empty($property_type[3]->title))
      <div class="col-md-6 col-lg-5 mt-4">
        <div class="location-item bg-holder bg-overlay-black-50 text-center" style="background-image: url({{url('uploads/type/'.$property_type[3]->image)}});" >
          <a class="position-relative" href="{{url('property/'.$property_type[3]->slug)}}">{{$property_type[3]->title}}</a>
          <a class="position-relative listing-list" href="{{url('property/'.$property_type[3]->slug)}}">View listing</a>
        </div>
      </div>
      @endif
      @if(!empty($property_type[4]->title))
      <div class="col-md-6 col-lg-7 mt-4">
        <div class="location-item bg-holder bg-overlay-black-50 text-center" style="background-image: url({{url('uploads/type/'.$property_type[4]->image)}});" >
          <a class="position-relative" href="{{url('property/'.$property_type[4]->slug)}}">{{$property_type[4]->title}}</a>
          <a class="position-relative listing-list" href="{{url('property/'.$property_type[4]->slug)}}">View listing</a>
        </div>
      </div>
      @endif
    </div>
  </div>
</section>
<!--=================================Property Collections For You ends  -->
    

   <!--=================================
About us --> 
<section style="padding-top:60px;">
      <div class="container-fluid ">
        <div class="container">
         
            <div class="row">
                        

                  <div class="col-lg-6 col-md-6 col-sm-6">
                      <img src="{{url('assets/front/')}}/images/about/about-us.jpg" alt="Coming Key About Image" style="width:100%; border-radius: 10px;">
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="row">
                  <h2 class="homeCustomh2"><a>About Coming Keys </a></h2><br>
                  <div class="homeCustomh5"><a>A Unit of RVS COMINGKEYS PRIVATE LIMITED</a></div>
                  <p class="para-bold"> </p>
                  <p class="para" align="justify">Welcome to <strong>Coming Keys</strong>, your trusted partner in the real estate journey. We are a professional real estate consultancy firm owned and operated by <strong>RVS COMINGKEYS PRIVATE LIMITED</strong>, legally registered under the Companies Act.</p>
                  <p>We take pride in operating with full transparency and compliance. We are officially registered with the Haryana Real Estate Regulatory Authority (HRERA: RC/HARERA/GGM/3716/3311/2025/593).</p>
                  <p>What We Do As a RERA Registered Real Estate Consultancy, we bridge the gap between homebuyers and premium properties. </p>
                  
                </div>
              </div>
            
            
           
          </div>
        </div>
      </div>
    </section>   

    
    
    
<section class="space-ptb0" id="counter33">
   <div class="container-fluid">
      <div class="container">
         <div class="bg p-0">
            <div class="row">
               <div class="col-lg-4">
                  <!-- Main title -->
                  <div class="main-title-5 main-title-7">
                     <div class="homeExperienceBlock"><span style="color: #b49141;"><span class="mycount">15+</span> Years of Experience</span></div>
                     <div class="title-border mb-4">
                        <center>
                           <div class="title-border-inner"></div>
                           <div class="title-border-inner"></div>
                           <div class="title-border-inner"></div>
                        </center>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8">
                  <div class="row">
                     <div class="col-sm-6 col-lg-6">
                        <div class="counter">
                           <div class="counter-icon">
                              <i class="flaticon-happy fa-3x text-primary"></i>
                           </div>
                           <div class="counter-content">
                              <span class="timer text-dark" data-to="1790" data-speed="10000">10000+</span>
                              <label class="text-dark">Happy Clients</label>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-lg-6">
                        <div class="counter">
                           <div class="counter-icon">
                              <i class="flaticon-customer fa-3x text-primary"></i>
                           </div>
                           <div class="counter-content align-self-center">
                              <span class="timer text-dark" data-to="245" data-speed="10000">200+</span>
                              <label class="text-dark">Skilled Experts</label>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-lg-6">
                        <div class="counter">
                           <div class="counter-icon">
                              <i class="flaticon-like-1 fa-3x text-primary"></i>
                           </div>
                           <div class="counter-content">
                              <span class="timer text-dark" data-to="491" data-speed="10000">100+</span>
                              <label class="text-dark">Channel Associates</label>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-lg-6">
                        <div class="counter">
                           <div class="counter-icon">
                              <i class="flaticon-megaphone fa-3x text-primary"></i>
                           </div>
                           <div class="counter-content">
                              <span class="timer1 text-dark" style="position: relative;
    font-size: 32px;
    line-height: 36px;
    font-family: "Rubik", sans-serif;
    color: #ffffff;
    margin-bottom: 10px;
    display: block;">10 Million sq.ft</span>
                              <label class="text-dark">Area Sold</label>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>   
    <!--=================================
Tranding Projects -->
<section class="space-pb">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title">
          <h2 class="homeCustomh2">Trending Projects</h2>
          <div class="sub-title text-end"> <span> Find here latest trending projects</span></div>
        </div>
      </div>
    </div>
    <div class="row">
      
      
      @foreach($home_property as $hp)
      <div class="col-lg-3">
             <div class="blog-post bg-overlay-black-50 bg-holder mb-4" style="background-image: url({{url('uploads/property/'.$hp->image)}});">
            <div class="blog-post-info">
              <div class="blog-post-category">
                
                <a href="{{url('property-detail/'.$hp->slug)}}">On Request</a>
                </div>
              <div class="blog-post-title homeCustomh5"><a href="{{url('property-detail/'.$hp->slug)}}">{{$hp->title}}</a></div>
              <p style="color:#fff;">{{$hp->location_name}},{{$hp->city_name}}</p>
            </div>
          </div>
          </div>
          @endforeach
    </div>
  </div>
</section>


    
<section class="space-pb" style="background: url({{ url('assets/front/images/new-bg.jpg') }}); padding-top: 60px;">
  <div class="container">
      
      <div class="row">
   
        <div class="col-md-8">
       <div class="row">
      <div class="col-lg-6 mb-6 mb-lg-0">
        <div class="section-title">
          <h3 class="homeCustomh2">Latest News</h3>
         
        </div>
        <div class="widget-content" style="background-color:#fff;">
        <marquee direction="up" height="350" onmouseover="this.stop();" onmouseout="this.start();">
        @foreach($news as $key)
              <div class="d-flex mb-3 align-items-top" style="border: 1px solid #ddd; padding:4px; margin:5px;">
                <div class="avatar avatar-xl h-auto" style="width:110px;">
                  <img class="img-fluid" src="{{url('uploads/property/1681370944.png')}}" alt="{{$key->title}}" style="height:60px;">
                </div>
                <div class="ms-3">
                  <a class="text-dark" href="#"> {!! Str::words($key->title, 8, ' ...') !!}</a>
                  <a class="d-flex font-sm text-dark" href="#">{{date('F d,Y', strtotime($key->created_at))}}</a>
                </div>
              </div>
        @endforeach
        </marquee>
            </div>
      </div>
        
        
      <div class="col-lg-6 mb-6 mb-lg-0">
        <div class="section-title">
          <h4 class="homeCustomh2"> Property Blogs</h4>
        </div>
        <div class="widget-content" style="background-color:#fff;">
        <marquee direction="up" height="350" onmouseover="this.stop();" onmouseout="this.start();">
        @foreach($blogs as $key)
              <div class="d-flex mb-3 align-items-top" style="border: 1px solid #ddd; padding:4px; margin:5px;">
                <div class="avatar avatar-xl h-auto" style="width:110px;">
                  <img class="img-fluid" src="{{ url('uploads/blog/'.$key->image) }}" alt="{{$key->img_alt}}" style="height:60px;">
                </div>
                <div class="ms-3">
                  <a class="text-dark" href="{{url('blog/'.$key->slug)}}.html">{!! Str::words($key->title, 10, ' ...') !!}</a>
                  <a class="d-flex font-sm text-dark" href="{{url('blog/'.$key->slug)}}.html">{{date('F d,Y', strtotime($key->created_at))}}</a>
                </div>
              </div>
              @endforeach
              @foreach($blogs as $key)
              <div class="d-flex mb-3 align-items-top">
                <div class="avatar avatar-xl h-auto" style="width:110px;">
                  <img class="img-fluid" src="{{ url('uploads/blog/'.$key->image) }}" alt="{{$key->img_alt}}" style="height:60px;">
                </div>
                <div class="ms-3">
                  <a class="text-dark" href="{{url('blog/'.$key->slug)}}.html">{!! Str::words($key->title, 10, ' ...') !!}</a>
                  <a class="d-flex font-sm text-dark" href="{{url('blog/'.$key->slug)}}.html">{{date('F d,Y', strtotime($key->created_at))}}</a>
                </div>
              </div>
              @endforeach
              </marquee>
            </div>
      </div>
           
         
            </div>
      
    </div>
        
      

  <div class="col-md-4">
   <div class="row">
      <div class="col-lg-12 mb-12 mb-lg-0">
         <div class="section-title">
            <h4 class="homeCustomh2">Customer Say</h4>
         </div>
         <div class="owl-carousel owl-nav-top-left owl-loaded owl-drag" data-nav-dots="true" data-nav-arrow="false"
            data-items="1" data-md-items="1" data-sm-items="1" data-xs-items="1" data-xx-items="1" data-space="0">
            <div class="owl-stage-outer">
               <div class="owl-stage" style="transform: translate3d(-1728px, 0px, 0px); transition: all 1s ease 0s; width: 3456px;">
               @foreach ($testimonials as $k => $key)
                  <div class="owl-item" style="width: 576px;">
                     <div class="item">
                         @if($key->type=='Text')
                        <div class="testimonial-02">
                           <div class="testimonial-content">
                              <p style="font-size:14px;"><i class="fas fa-quote-right quotes"></i>{!! html_entity_decode(($key->description)) !!}</p>
                           </div>
                           <div class="testimonial-author">
                              <div class="testimonial-avatar avatar avatar-lg me-3">
                                 <img class="img-fluid rounded-circle" src="{{ url('uploads/testimonial/'.$key->image) }}" alt="{{$key->img_alt}}">
                              </div>
                              <div class="testimonial-name">
                                 <div class="text-primary mb-1 homeCustomh6">{{$key->title}}</div>
                                 <span>{{$key->department}}</span>
                              </div>
                           </div>
                        </div>
                        @else
                         <iframe style="width:100%; height:350px;" src="https://www.youtube.com/embed/{{getYoutubeIdFromUrl($key->description)}}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        @endif
                     </div>
                    </div>
               @endforeach
               
              
                    
               </div>
            </div>
            <div class="owl-nav disabled">
               <button type="button" role="presentation" class="owl-prev"><i class="fas fa-chevron-left"></i></button>
               <button type="button" role="presentation" class="owl-next"><i class="fas fa-chevron-right"></i></button>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
     
     
  </div>
</section>


  <!-- start faq section -->
  <section class="space-ptb space-pb popup-gallery overflowx-h" id="faq33">
   <div class="container-fluid">
      <div class="container">
         <div class="bg p-0">
            <div class="row justify-content-center">
               <div class="col-lg-8">
                  <div class="main-title-5 main-title-7 text-center">
                     <h6 class="mb-4 homeCustomh2">Frequently Asked Questions</h6>
                     <div class="title-border mb-4">
                        <center>
                           <div class="title-border-inner"></div>
                           <div class="title-border-inner"></div>
                           <div class="title-border-inner"></div>
                        </center>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row justify-content-center">
               <div class="col-lg-10">
                  <div class="accordion faq-accordion" id="faqAccordion">

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading1">
                           <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                              1. Why choose Coming Keys as one of the best property consultants in Gurgaon?
                           </button>
                        </div>
                        <div id="faqCollapse1" class="accordion-collapse collapse show Customh2" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              Coming Keys offers expert guidance, verified listings, transparent advice, site visits, and end-to-end support for buying property in Gurgaon.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading2">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                              2. What property services does Coming Keys offer?
                           </button>
                        </div>
                        <div id="faqCollapse2" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              We provide property buying, selling, investment consulting, project comparison, resale assistance, leasing, and property management services.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading3">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                              3. Can Coming Keys help me buy property in Gurgaon?
                           </button>
                        </div>
                        <div id="faqCollapse3" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              Yes. Our real estate consultants help you compare projects, evaluate locations, negotiate prices, and complete the buying process with confidence.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading4">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                              4. What types of properties can I buy through Coming Keys?
                           </button>
                        </div>
                        <div id="faqCollapse4" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              Choose from residential projects, luxury apartments, builder floors, villas, commercial properties, office spaces, retail shops, and SCO plots in Gurgaon.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading5">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                              5. Which areas in Gurgaon do you serve?
                           </button>
                        </div>
                        <div id="faqCollapse5" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              We serve Golf Course Road, Golf Course Extension Road, Dwarka Expressway, Sohna Road, SPR Road, New Gurgaon, and other prime locations.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading6">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse6" aria-expanded="false" aria-controls="faqCollapse6">
                              6. Why should I use a property consultant instead of buying directly?
                           </button>
                        </div>
                        <div id="faqCollapse6" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading6" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              A professional property consultant helps you compare projects, verify documents, negotiate better prices, and make informed investment decisions.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading7">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse7" aria-expanded="false" aria-controls="faqCollapse7">
                              7. Do you assist NRIs and first-time homebuyers?
                           </button>
                        </div>
                        <div id="faqCollapse7" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading7" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              Yes. We provide complete assistance with property selection, documentation, financing guidance, and hassle-free transactions for NRIs and first-time buyers.
                           </div>
                        </div>
                     </div>

                     <div class="accordion-item">
                        <div class="accordion-header homeCustomh2" id="faqHeading8">
                           <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse8" aria-expanded="false" aria-controls="faqCollapse8">
                              8. How can I schedule a property consultation or site visit?
                           </button>
                        </div>
                        <div id="faqCollapse8" class="accordion-collapse collapse Customh2" aria-labelledby="faqHeading8" data-bs-parent="#faqAccordion">
                           <div class="accordion-body">
                              Contact Coming Keys through our website or call our team to book a free property consultation or guided site visit.
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
  <!-- end faq section -->
<section class="space-ptb0 popup-gallery overflowx-h" style="padding-top: 60px;">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="section-title">
            <h5 align="center" class="homeCustomh2">Awards & Recognitions</h5>
          </div>
        
        <div class="carousel-gallery popup-gallery">
              <div class="swiper-container">
                  <div class="swiper-wrapper">
                      @foreach ($rewards_data as $k => $key)
                      <div class="swiper-slide portfolio-img">
                          <a href="{{url('uploads/awards/'.$key->image)}}"  class="portfolio-img">
                              <div class="image" style="background-image: url({{url('uploads/awards/'.$key->image)}})">
                                  <div class="overlay">
                                      <em class="mdi mdi-magnify-plus"></em>
                                  </div>
                              </div>
                          </a>
                      </div>
                      @endforeach
                      
                  </div>
                  <div class="swiper-pagination"></div>
              </div>
        </div>
      </div>
      
    </div>
  </section>

  
   @endsection