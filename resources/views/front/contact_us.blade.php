@extends('front.include.master')
@section('content')
<style>
    .contactUsCustomH2 {
    font-size: 26px !important;
    font-weight: 400 !important;
    letter-spacing: -1.0px;
}
</style>
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/01.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Contact Us</h1>
        <p class="text-white lead">Coming Keys is your ideal choice for a real estate partner. Our expertise, personalized service, and commitment to your best interests set us apart.</p>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Contact Us</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<section class="space-pb mt-n5 position-relative z-index-1">
  <div class="container">
    <div class="row g-0 bg-white shadow">
      <div class="col-lg-7 bg-white">
        <div class="contact-form p-md-5 p-4">
          <h2 class="mb-4 text-primary contactUsCustomH2">Get in Touch with Coming Keys</h2>
          <form class="pt-3 contact_form myForm" method="post" action="{{url('send-mail')}}">
          @csrf               
          <input type="hidden" name="redirect_url" value="contact-us">
               <input type="hidden" name="source" value="Contact Us">
               <input type="hidden" name="subject" value="Contact Us Enquiry">
            <div class="row">
              <div class="mb-3 col-md-6">
                <label class="form-label">Your name</label>
                <input type="text" class="form-control" id="name" placeholder="Your name" name="name" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">Your email</label>
                <input type="email" class="form-control" id="inputEmail4" placeholder="Your email" name="email" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">Your phone</label>
                <input type="text" class="form-control" id="phone" placeholder="Your phone" name="phone" required>
              </div>
              <div class="mb-3 col-md-6">
                <label class="form-label">Subject</label>
                <input type="text" class="form-control" id="subject" placeholder="Subject" name="subject" required>
              </div>
              <div class="mb-3 col-md-12">
                <label class="form-label">Your message</label>
                <textarea class="form-control" rows="4" placeholder="Your message" name="message"></textarea>
              </div>
              <div class="mb-3 col-md-12">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="customCheck1">
                  <label class="custom-control-label pe-5" for="customCheck1">I consent to having this website store my submitted information so they can respond to my inquiry. I agree to the <a href="{{url('/terms-conditions')}}">Terms and Conditions</a> and the <a href="{{url('/privacy-policy')}}">Privacy Policy</a>.</label>
                </div>
              </div>
              <div class="col-md-12">
                <button type="submit" class="btn btn-primary" href="#">Send message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-5 bg-primary p-md-5 p-4">
        <h2 class="text-white mb-4 contactUsCustomH2">Contact Information</h2>
        <div class="contact-address mt-0 me-5 pe-5">
               <div class="contact-item"><p class="fw-strong text-white">RVS COMINGKEYS PRIVATE LIMITED</p></div>
            <div class="contact-item">
              <p class="fw-normal"> <i class="fa fa-map-marker me-2 fa fa-flip-horizontal"></i>215, 2nd Floor, Vipul Trade Center, Sector - 48, Sohna Road, District Gurugram, Haryana -122101</p>
            </div>
            <div class="contact-item">
             <div class="me-4 d-inline-block">
              <a href="tel:+91 93-5555-8585" style="color: #fff;"><i class="fa fa-phone me-4 fa fa-flip-horizontal"></i> +91 93-5555-8585 </a>
            </div>
            </div>
            <br>
            <div class="contact-item">
             <div class="me-5 d-inline-block">
             <a class="text-darkd" href="mailto:info@comingkeys.com" style="color:#fff;"> <i class="fa fa-envelope me-4 fa fa-flip-horizontal"></i> info@comingkeys.com</a>
            </div>
            </div>
            <br>
            <div class="contact-item">
             <div class="me-5 d-inline-block">
             <a class="text-darkd"  style="color:#fff;"> <i class="fa fa-globe me-4 fa fa-flip-horizontal"></i> www.comingkeys.com</a>
            </div>
            </div>
                 
                 
          </div>
      </div>
    </div>
  </div>
</section>
<iframe src="https://www.google.com/maps/embed?pb=!1m19!1m8!1m3!1d14037.645521870634!2d77.0418322!3d28.4068413!3m2!1i1024!2i768!4f13.1!4m8!3e6!4m0!4m5!1s0x390d2299943b9043%3A0x2f521df48a7e3413!2sVipul%20Trade%20Centre%20Sohna%20-%20Gurgaon%20Rd%20Dhani%2C%20Sector%2048%20Gurugram%2C%20Haryana%20122018!3m2!1d28.4068413!2d77.0418322!5e0!3m2!1sen!2sin!4v1699192741070!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

@endsection