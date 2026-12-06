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
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/awards.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h2 class="text-white letterSpacing0">Awards and Achievements of Coming Keys</h2>
        <h2 class="text-white lead customH2 ">Our Industry Recognition and Milestones</h2>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home / Awards and Achievements of Coming Keys</a></li>
            
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>

<section class="space-pb" style="margin-top: 50px;">
    <div class="container">
        <div class="row"> 
        @foreach ($rewards as $k => $key)
            <div class="col-md-4 mb-3 mb-md-3" >
                <div style="border: 3px solid #b29b4b;">
                    <center>
                        <a class="popup popup-single" href="{{url('uploads/awards/'.$key->image)}}" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="View">
                        <img src="{{url('uploads/awards/'.$key->image)}}" alt="{{$key->img_alt}}" class="img-fluid" style="height: 290px; padding: 10px;">
                        </a>
                    </center>
                </div>
            </div>
        @endforeach
        </div>
    </div>
</section>
@endsection