@extends('front.include.master')

@section('content')
<!--Breadcrumb section starts-->
<section class="sub-header-main-amwd-section" style="background:linear-gradient(0deg, rgba(0,0,0,.5), rgba(0,0,0,.5)), url({{ URL::asset('front/images/sub-header/news.jpg') }}); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="container bt_bb_port port">
        <h1><span class="bt_bb_headline_content"><span>News & Events</span></span></h1>
    </div>
</section>
<!--Breadcrumb section ends-->
<main>
    <div class="blog-area">
        <div class="container">
            <div class="row">

                <!--Blog post starts-->
                <div class="col-xl-12 order-xl-12 order-xl-1 order-1">
                    <div class="blog-section style1 pt-60">
                        <div class="container">

                            <div class="row">
                                <!--1st News  starts-->
                                @foreach ($news as $key)
                                <div class="col-md-4">
                                    <div class="amwd-news-post-content">
                                        <div class="amwd-news-post-heading">
                                            <div class="amwd-news-post-image">
                                                <a href="{{ $key->description }}" target="_blank"><img src="{{ url('uploads/news/'.$key->image) }}" alt="{{$key->img_alt}}"> </a>
                                            </div>
                                        </div>
                                        <div class="amwd-news-post-text">
                                            <div class="amwd-news-post-text-inner">
                                                <div class="amwd-news-post-text-main">
                                                    <h4 class="entry-title amwd-news-post-title" style="min-height: 60px !important;">
                                                        <a href="{{ $key->description }}" target="_blank">{{$key->title}}</a>
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                <!--1st News Stop-->
                            </div>

                            <!--pagination starts-->
                            <!-- <div class="post-nav nav-res pt-20     pb-60">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2  col-xs-12 ">
                                        <div class="page-num text-center">
                                            <ul>
                                                <li class="active"><a href="#">1</a></li>
                                                <li><a href="#">2</a></li>
                                                <li><a href="#">3</a></li>
                                                <li><a href="#">4</a></li>
                                                <li><a href="#"><i class="lnr lnr-chevron-right"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!--pagination ends-->
                        </div>
                    </div>
                </div>
                <!--Blog post ends-->

            </div>
        </div>
    </div>
</main>
@endsection