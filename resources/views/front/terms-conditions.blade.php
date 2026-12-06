@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Terms & Conditions</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Terms & Conditions</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<!--Breadcrumb section ends-->
<section class="space-pb" style="margin-top: 50px;">
   <div class="container">
      <div class="row"> 
         <div class="col-md-12">
         <div class="section-title v3">
               <h2>Terms & Conditions</h2>
            </div>
            <div class="about-text res-box">
               {!! $page_data->description !!}
            </div>
         </div>
      </div>
   </div>
</section>
@endsection