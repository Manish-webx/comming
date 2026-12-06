@extends('front.include.master')

@section('content')
<!--Breadcrumb section starts-->
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/02.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <h1 class="text-white">Real Estate Developers in Delhi NCR</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Developers</li>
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
        @if(count($builder)>0)
        @foreach ($builder as $k => $key)  
         <div class="col-md-3 mb-2 mb-md-2">
            <a href="{{url('property-search?builder='.$key->id)}}">
            <img class="img-fluid builder-logo-c" src="{{ url('uploads/builder/'.$key->image) }}" alt="{{$key->img_alt}}" style="border-radius: 5px;">
            </a>
         </div>
        @endforeach
        @endif
      </div>
   </div>
</section>

@endsection