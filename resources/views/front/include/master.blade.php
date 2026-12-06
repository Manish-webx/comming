<!DOCTYPE html>
<html  lang="en">
<head>
  @include('front.include.head')
  <meta name="google-site-verification" content="DW2tKakaZgr4iPyrKyTlGQH57TgdLRdK7mhtDgmVxX0" />
     <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-1DLW2MZLG1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-1DLW2MZLG1');
    </script>
</head>
<body>
<?php /*
<!-- Google Tag Manager (noscript) -->
 <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MGLF82S8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
 */ ?>


 
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5FXML64Q"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


<input type="hidden" value="{{url('')}}" id="base_url" >
  @include('front.include.header')
  <main>
  @yield('content')
  @include('front.include.footer')
  </main>
  @include('front.include.footer-script') 
</body>
</html>