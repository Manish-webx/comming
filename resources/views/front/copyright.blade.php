@extends('front.include.master')

@section('content')
<!--Breadcrumb section starts-->
<section>
    <div class="ProDclstSwn ProdlPgrMnSwn AbtTleMn">
        <div class="ProdctLstBnnrSwvr LndHeadr">
            <img src="assets/front/images/Commercial.jpg" alt="commercial property in gurgaon"/>
        </div>
        <div class="PrJcrLsemn"><h1>Copyright Policy</h1></div>
    </div>
</section>
<!--Breadcrumb section ends-->
<div class="terms-section">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12">
            <div class="section-title v3">
               <h2>Copyright Policy</h2>
            </div>
            <div class="about-text res-box">
               {!! $page_data->description !!}
            </div>
         </div>
      </div>
   </div>
</div>
@endsection