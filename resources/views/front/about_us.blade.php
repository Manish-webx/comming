@extends('front.include.master')
@section('content')
   <style>
      .customh1 {
         font-size: 58px;
         font-style: normal;
         font-weight: 300;
         letter-spacing: -2.2px;
         font-family: "Rubik", sans-serif;
      }
      .aboutH3 {
         font-size: 30px;
         font-weight: 400;
         letter-spacing: -2.0px;
      }
      .aboutH4 {
         font-size: 26px;
         font-weight: 400;
         letter-spacing: -1.0px;
      }
      .aboutH5 {
         font-size: 22px;
         font-weight: 400;
         letter-spacing: -1.0px;
      }
      .visionMissionBox h3 {
         font-size: 33px;
         color: #0f2b7f;
         font-family: "Didot";
         margin-bottom: 30px;
      }
   </style>
   <section class="page-title bg-holder bg-overlay-black-50"
      style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
      <div class="container">
         <div class="row justify-content-center position-relative">
            <div class="col-lg-6 text-center">
               <h1 class="text-white">About Us</h1>
               <p class="text-white lead">Turning Dreams into Addresses: Your Journey, Our Expertise</p>
               <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                     <li class="breadcrumb-item active">/ About Us</li>
                  </ol>
               </nav>
            </div>
         </div>
      </div>
   </section>
   <section class="space-ptb bg-dark-half-lg">
      <div class="container">
         <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
               <div class="row">
                  <h2 class="aboutH3"><a>About Coming Keys</a></h2>
                  <h3 class="aboutH5"><a>A Unit of RVS COMINGKEYS PRIVATE LIMITED</a></h3>
                  <br>
                  <p class="para-bold"> </p>
                  <p class="para" align="justify">Welcome to <strong>Coming Keys</strong>, your trusted partner in the real
                     estate journey. We are a professional real estate consultancy firm owned and operated by <strong>RVS
                        COMINGKEYS PRIVATE LIMITED</strong>, legally registered under the Companies Act.</p>
                  <p class="para" align="justify">We take pride in operating with full transparency and compliance. We are
                     officially registered with the Haryana Real Estate Regulatory Authority (<strong>HRERA:
                        RC/HARERA/GGM/3716/3311/2025/593</strong>).</p>
                  <p class="para" align="justify"><strong>What We Do</strong> As a <strong>RERA Registered Real Estate
                        Consultancy</strong>, we bridge the gap between homebuyers and premium properties. We do not just
                     show listings; we provide expert market analysis, legal clarity, and end-to-end support for:
                  <ul style="margin-left:20px;">
                     <li> Residential Property Booking</li>
                     <li> Commercial Real Estate Investments</li>
                     <li> Property Consultation & Management</li>
                  </ul>
                  </p>

               </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
               <img src="{{ url('assets/front/images/') }}/about/about-us.jpg" alt="About Us"
                  style="width:100%; border-radius: 10px;">
            </div>
            <div class="col-lg-12 col-md-12 col-sm-6">
               <p><strong>Our Philosophy</strong> At Coming Keys, we believe in building relationships based on trust and
                  facts. Unlike others, we do not make unrealistic promises. Our goal is to simplify the complex process of
                  buying and selling property by providing accurate information and professional guidance.</p>
               <p>Whether you are a first-time homebuyer or an experienced investor, our team ensures your investment is
                  secure and legally verified.</p>
               <p><strong>Legal Information:</strong>
               <ul style="margin-left:20px;">
                  <li><strong>Operating Entity:</strong> RVS COMINGKEYS PRIVATE LIMITED</li>
                  <li><strong>Nature of Business:</strong> Real Estate Consultancy Services</li>
                  <li><strong>Regulatory License:</strong> HRERA Registered (HRERA: RC/HARERA/GGM/3716/3311/2025/593)</li>
               </ul>

               </p>
            </div>
         </div>
      </div>
   </section>
   <section class="mission-area">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-6">
               <div class="mission-content">
                  <div class="section-title1 mb-40">
                     <!--<span class="sub-title1">FOUNDER'S MESSAGE</span>-->
                     <p class="title aboutH4 mb-2">Mr. Rajan Raheja</p>
                     <h2 class="title aboutH4">15+ years of leadership in real estate sector</h2>
                  </div>
                  <div align="justify"><strong>Rajan Raheja</strong>, a visionary leader behind Coming Keys, is the first
                     generation entrepreneur of the family and is an acknowledged expert of the Indian Real Estate market.
                     With an illustrious career spanning 15+ years in the real estate industry and after working with
                     various companies like All check deals, 99 acres, Vatika, Adani. Rajan Raheja has become a true
                     luminary in the world of property transactions and investments. <br><br>
                     Rajan Raheja founded Coming Keys on the principles of integrity, innovation, and exceptional service,
                     and over the years, they have translated these principles into remarkable success. He is not only a
                     shrewd entrepreneur but also a dedicated mentor, having nurtured and inspired countless real estate
                     professionals in their journey to success.
                     In a field as dynamic and competitive as real estate, Rajan Raheja has consistently risen to the
                     occasion, adapting to industry trends and setting new standards of excellence. His passion, vision,
                     and unparalleled dedication to client satisfaction have made Coming Keys, a beacon of success in the
                     real estate world.
                  </div>
                  <a href="#" target="_self" rel="nofollow" class="btn transparent-btn">
                  </a>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="mission-img">
                  <img decoding="async" src="{{ url('assets/front/images/') }}/Rajan-Raheja-Photo.png"
                     alt="CEO Rajan Raheja" style="width:100%; border-radius: 10px;" alt="ceo image">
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
                        <div class="customh1"><span style="color: #b49141;"><span class="mycount">15+</span> Years of
                              Experience</span></div>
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
                                 <span class="timer text-dark" data-to="1090" data-speed="10000">
                                    10 Million Sqft</span>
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
   <section class="mission-area">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-6">
               <div class="mission-img">
                  <img decoding="async" src="{{ url('assets/front/images/') }}/about/mission.jpg"
                     alt="Coming Keys Mission Image" style="width:100%; border-radius: 10px;">
               </div>
            </div>
            <div class="col-lg-6">
               <div class="mission-content">
                  <div class="section-title1">
                     <span class="sub-title1"><strong>Why Choose Us ?</strong></span>
                     <h2 class="title aboutH4">"We're the key to your real estate success"</h2>
                  </div>
                  <div align="justify">Coming Keys Real Estate is your ideal choice for a real estate partner. Our
                     expertise, personalized service, and commitment to your best interests set us apart. We measure our
                     success by your satisfaction and deliver results. We're not just a business; we're an active part of
                     the community we serve.<br><br> Our integration of technology and a proven track record further
                     solidify our dedication to excellence. Choose Coming Keys Real Estate to unlock the door to your real
                     estate dreams.</div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section style="padding-top: 60px;">
      <div class="container-fluid">
         <div class="container">
            <div class="bg p-0 visionMission">
               <div class="row">
                  <div class="col-lg-6">
                     <div class="testimonial visionMissionBox">
                        <div class="testimonial-item "
                           style="background:#ffffff; padding: 25px; border-right: 2px solid #f9efd6;">
                           <h3>VISION</h3>
                           <p class="testimonial-content" style="color:#000; font-size: 17px;">
                           <div class="testimonial-quote"
                              style="margin-bottom:0px; color: rgb(145 143 143 / 20%); display:inline; margin-right:5px;">
                              <i class="fas fa-quote-left" style="font-size: 28px;"></i></div> In order to make real estate
                           a journey of limitless prospects, underpinned by trust, innovation, and unrivaled client
                           happiness, our vision is to be the reliable key that unlocks these ambitions. Transparency,
                           ethics, and empowerment, in our vision of the future, will reinvent the real estate experience
                           and ensure the success of our clients for many generations.
                           <div class="testimonial-quote"
                              style="font-size: 28px; margin-bottom:0px; color: rgb(145 143 143 / 20%); display:inline; margin-left:5px;position: absolute;margin-top: -11px;">
                              <i class="fas fa-quote-right"></i></div>
                           </p>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="testimonial visionMissionBox">
                        <div class="testimonial-item visionMissionBox" style="background:#ffffff; padding: 25px;">
                           <h3>MISSION</h3>
                           <p class="testimonial-content" style="color:#000; font-size: 17px;">
                           <div class="testimonial-quote"
                              style="margin-bottom:0px; color: rgb(145 143 143 / 20%); display:inline; margin-right:5px; ">
                              <i class="fas fa-quote-left" style="font-size: 28px;"></i></div> Our mission is to provide
                           exceptional real estate services that empower our clients to make informed and confident
                           decisions in the buying, selling, and investing in properties. We are committed to delivering
                           unparalleled customer service, leveraging our expertise, and embracing the latest technology to
                           streamline the real estate process.<div class="testimonial-quote"
                              style="font-size: 28px; margin-bottom:0px; color: rgb(145 143 143 / 20%); display:inline; margin-left:5px;position: absolute;margin-top: -11px;">
                              <i class="fas fa-quote-right"></i></div>
                           </p>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </section>




   <section class="space-ptb">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-lg-12">
               <div class="section-title">
                  <h2>Coming Keys Management</h2>
                  <div class="sub-title text-end"> <span>Meet the outstanding performers in our industry-award-winning team
                        of professionals</span></div>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-lg-0">
               <div class="team">
                  <div class="team-img">

                     <img class="img-fluid" src="{{ url('assets/front/images') }}/rajan-raheja.png" alt="Mr. Rajan Raheja"
                        width="275.99" height="347">
                  </div>
                  <div class="team-info shadow-sm">
                     <a class="team-name">Mr. Rajan Raheja</a>
                     <p class="team-leader mb-0" style="color:#000;">Director </p>

                  </div>
               </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-lg-0">
               <div class="team">
                  <div class="team-img">

                     <img class="img-fluid" src="{{ url('assets/front/images') }}/02.jpg" alt="Mrs. Shalini Gugnani">
                  </div>
                  <div class="team-info shadow-sm">
                     <a class="team-name">Mrs. Shalini Gugnani</a>
                     <p class="team-leader mb-0" style="color:#000;">Director</p>

                  </div>
               </div>
            </div>

         </div>
      </div>
   </section>



   <div class="container-fluid">

      <div class="container">
         <div class="row"> <img class="img-fluid" src="{{ url('assets/front/images') }}/why-choose-us-about.jpeg"
               alt="why choose us" style="border-radius:50px;"></div>
      </div>

   </div>

   <section class="space-pb popup-gallery overflowx-h" style="padding-top: 60px;">
      <div class="container-fluid">
         <div class="row">
            <div class="col-12">
               <div class="section-title">
                  <h2 align="center">Awards and Industry Recognitions</h2>
               </div>

               <div class="carousel-gallery popup-gallery">
                  <div class="swiper-container">
                     <div class="swiper-wrapper">
                        @foreach ($rewards as $k => $key)
                           <div class="swiper-slide portfolio-img">
                              <a href="{{url('uploads/awards/' . $key->image)}}" class="portfolio-img">
                                 <div class="image" style="background-image: url({{url('uploads/awards/' . $key->image)}})">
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