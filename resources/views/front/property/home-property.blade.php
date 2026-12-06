<style>
   section#commercial-residential-blog .owl-prev {
      top: 30%;
   }

   section#commercial-residential-blog .owl-next {
      top: 30%;
   }
</style>
<div id="tab-residendial" class="owl-carousel tab-residendial">
   @if(count($property)>0)
   @foreach ($property as $k => $key)
   <!-- item -->
   <div class="item">
      <div class="cf-title" style="border: 1px solid #ddd; padding:0px; display: inline-block; margin: 4px;">
         <div class="imagesad">
            <a href="{{url('properties/'.$key->slug)}}">
               <img src="{{ url('front/images/favicon-16x16.png') }}" data-src="{{ url('uploads/property/'.$key->image) }}" alt="{{$key->img_alt}}" class="home-property-img">
               <div class="ongoing-projects ">{{$key->pro_status}}</div>
            </a>
         </div>
         <div class="recentlypro">
            <h3><a href="{{url('properties/'.$key->slug)}}">{{$key->title}}</a></h3>
            <div class="bhksubtext"><span class="listing-floor"><i class="fa fa-building" aria-hidden="true"></i></span> {{$key->area}}</div>
            <div class="bhksubtext"><span class="listing-location"><i class="fa fa-map-marker"></i></span> {{$key->location_name}}, {{$key->city_name}}</div>
            <h5><i class="fa fa-inr" aria-hidden="true"></i> {{$key->price}}</h5>
         </div>

      </div>
   </div>
   <!-- item -->
   @endforeach
   @else
   <div class="amwd-project-sec-main-border">
      <div class="row">
         <div class="col-md-4">
            <div class="row">
               <div style="padding:10px;">Property not available</div>
            </div>
         </div>
      </div>
   </div>
   @endif
</div>

<script>
   $(".tab-residendial").owlCarousel({
      autoPlay: 5000,
      items: 4,
      nav: true,
      responsiveClass: true,
      autoplay: true,
      autoplaySpeed: 1500,
      responsive: {
         0: {
            items: 1,
         },
         600: {
            items: 2
         },
         1000: {
            items: 4
         }
      }
   });
</script>