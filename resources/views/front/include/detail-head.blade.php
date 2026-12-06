<meta charset="UTF-8">
<title>{{ $data->meta_title }}</title>
<meta name='keywords' content="{{$data->meta_keywords}}">
<meta name='description' content="{{$data->meta_description}}">
<meta name="author" content="ElitePro Infra">
<!-- Start OG Tags -->
<meta property="og:title" content="{{ $data->meta_title }}">
<meta property="og:site_name" content="Elite Pro Infra">
<meta property="og:url" content="{{url()->current()}}">
<meta property="og:description" content="{{$data->meta_description}}">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ url('uploads/property/'.$data->image) }}">
<!-- End OG Tags -->
<link rel="canonical" href="{{url()->current()}}" />
<meta name="robots" content="index, follow">
<link rel="shortcut icon" href="{{ URL::asset('front/images/favicon-16x16.png') }}">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="content-type" content="text/html; charset=UTF-8">

<script type='text/javascript' src="{{ URL::asset('front/js/jquery/3.1.1/jquery.min.js') }}"></script>                         
<link type="text/css" rel="stylesheet" href="{{ URL::asset('front/css/deatils-style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
<link rel="stylesheet" href="{{ URL::asset('front/css/bootstrap.css') }}" type="text/css" media="all">
<!-- Fonts CSS -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lora:400,400italic,700" type="text/css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" type="text/css">
<link href="http://fonts.cdnfonts.com/css/cinzel') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ URL::asset('front/css/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('front/css/owl.theme.default.css') }}">
<script  type="text/javascript" src="{{ URL::asset('front/js/owl.carousel.js') }}"></script>
<link type="text/css" href="{{ URL::asset('front/css/details-plugin.css') }}" rel="stylesheet" />
<link type="text/css" href="{{ URL::asset('front/css/style-fixed.css') }}" rel="stylesheet" />
<script type='text/javascript' src="{{ URL::asset('front/js/js-bundle6bc5.js?ver=1.5.2') }}"></script>
<link rel="stylesheet" href="{{ URL::asset('front/css/ipad-responsive.css') }}" />
<link rel="stylesheet" href="{{ URL::asset('front/css/home-popup.css') }}" /> 
<style>
  /* ==============
  Form-Validation
===================*/

.error {
  color: #ff0000;
}

.parsley-error {
  border-color: $danger;
}
.parsley-errors-list {
  display: none;
  margin: 0;
  padding: 0;
}
.parsley-errors-list.filled {
  display: block;
}
.parsley-errors-list > li {
  font-size: 12px;
  list-style: none;
  color: #ff0000;
  margin-top: 5px;
}
</style>