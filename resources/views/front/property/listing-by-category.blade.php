@extends('front.include.master')

@section('content')

<section>
    <div class="ProDclstSwn project-header">
        <div class="ProdctLstBnnrSwvr LndHeadr">
                                        <video class="video1" autoplay="" muted="" id="video-bg" loop="true">
                    <source src="{{ URL::asset('assets/front/videos/commercial.mp4') }}" type="video/mp4" />
                </video>
                    </div>
        <div class="PrJcrLsemn"><h1>{{$type}} Projects</h1></div>
    </div>
</section>

<div class="clProlstMnSemvr">
@if(count($property)>0)
                                @foreach ($property as $k => $key)
                <div class="cl4smnvrSvr">
                <span class="featured">{{$key->pro_status}}</span>
            <a target="_blank" href="{{url('property-details/'.$key->slug)}}" class="lnkAll"></a>
            <div class="ProslSwn">
                <img src="{{ url('uploads/property/'.$key->image) }}" alt="{{$key->img_alt}}" style="height:350px;object-fit:cover;"/>
            </div>
            <div class="BlgNmeVrSwn">
                <div class="SwnClmnVr">
                    <div class="clmnvrSwnTv">
                        <h4>{{$key->title}}</h4>
                        <p>{{$key->location_name}}, {{$key->city_name}}</p>
                        <p><strong>₹{{$key->price}}</strong></p>
                    </div>
                </div>
                <div class="BtnDlSwvr">
                    <a target="_blank" href="../property-detail/omaxe-chowk.html">View Details </a>
                </div>
            </div>
        </div>
        @endforeach
                                @else
                                <div class="cl4smnvrSvr">
                                    <div style="padding:10px;">Property not available</div>
                                </div>
                                @endif
            
              
            </div>



@endsection