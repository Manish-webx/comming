
  <!-- JS Global Compulsory (Do not remove)-->
  <script src="{{url('assets/front/')}}/js/jquery-3.6.0.min.js"></script>
  <script src="{{url('assets/front/')}}/js/popper/popper.min.js"></script>
  <script src="{{url('assets/front/')}}/js/bootstrap/bootstrap.min.js"></script>

  <!-- Page JS Implementing Plugins (Remove the plugin script here if site does not use that feature)-->
  <script src="{{url('assets/front/')}}/js/owl-carousel/owl.carousel.min.js"></script>
  <script src="{{url('assets/front/')}}/js/magnific-popup/jquery.magnific-popup.min.js"></script>

    <script src="{{url('assets/front/')}}/js/jquery.appear.js"></script>
<!-- Page JS Implementing Plugins (Remove the plugin script here if site does not use that feature)-->
  <script src="{{url('assets/front/')}}/js/jarallax/jarallax.min.js"></script>
  <script src="{{url('assets/front/')}}/js/jarallax/jarallax-video.min.js"></script> 
    
  <!-- Template Scripts (Do not remove)-->
  <script src="{{url('assets/front/')}}/js/custom.js"></script>
    
     <script src="{{url('assets/front/')}}/js/counter/jquery.countTo.js"></script>

     <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.2.0/js/swiper.min.js"></script>

     <script src="{{url('assets/front/')}}/js/slick/slick.min.js"></script>

     <script src="{{url('/')}}/parsley/parsley.js"></script>
<script>
$(document).ready(function(){
  $('form').parsley();
});

$(document).ready(function(){
    $('.customer-logos').slick({
    slidesToShow: 6,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1500,
    arrows: true,
    dots: false,
    pauseOnHover: false,
    prevArrow: '<i class="slick-prev fas fa-angle-left"></i>',
    nextArrow: '<i class="slick-next fas fa-angle-right"></i>',
    responsive: [{
      breakpoint: 768,
      settings: {
        slidesToShow: 3
      }
    }, {
      breakpoint: 520,
      settings: {
        slidesToShow: 2
      }
    }]
    });
  });
</script>

<script type="text/javascript">
    
/*$(window).scroll(function() {    
    var scroll = $(window).scrollTop();    
    if (scroll >= 200) {
        showIcons();
    }   
    if (scroll < 200) {
        closeIcons();
    }
});*/

 function showIcons()
 {
     $('.navPanel.active').css('opacity','1');
     $('.intercom.active').removeClass('intercom').addClass('intercomCloseBtn');
     $('.intercomCloseBtn').html('<button class="btn-close"></button>');
     $('.intercomCloseBtn').attr('onclick','closeIcons();');
 }
 

 
 function closeIcons()
 {
     $('.navPanel.active').css('opacity','0');
     $('.intercomCloseBtn.active').addClass('intercom').removeClass('intercomCloseBtn');
     $('.intercom.active').html('<img class="img-responsive" src="{{ url('assets/front/icon/') }}/close.png" alt="intercom-icon">');
     $('.intercom').attr('onclick','showIcons();');
 }

</script>

@if(request()->is('/'))
   <script>
       $(document).ready(function() {
            setTimeout(function() {
                var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            }, 4000);
        });
   </script>
@endif