@extends('front.include.master')

@section('content')
<style>
    .amwd-news-post-excerpt-holder p {
    -webkit-box-orient: unset;
}
</style>
<!--Breadcrumb section starts-->
<section class="tbmi">
    <div class="container-fuild">
        <div class="sub-header"></div>
    </div>
</section>
<!--Breadcrumb section ends-->
<main>
    <!--Listing Filter starts-->
    <div class="filter-wrapper style1">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 order-xl-12 order-xl-1 order-1 left-container">
                    <nav id="breadcrumbs" style="float: left; margin: 16px;" >
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ url('/news-event') }}">News & Events</a></li>
                            <li>Details</li>
                        </ul>
                    </nav>
                    <div class="col-md-12">
                        <div class="amwd-news-post-content">
                            <div class="amwd-news-post-heading">
                                <div class="amwd-news-post-image">
                                    <a href="#"><img src="{{ url('uploads/news/'.$news->image) }}" alt="{{$news->img_alt}}"> </a>
                                </div>
                            </div>
                            <div class="amwd-news-post-text">
                                <div class="amwd-news-post-text-inner">
                                    <div class="amwd-news-post-text-main">
                                        <h4 class="entry-title amwd-news-post-title">
                                            <a href="#">{{$news->title}}</a>
                                        </h4>
                                        <div class="amwd-news-post-excerpt-holder">
                                            {!! $news->description !!}
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 order-xl-12 order-xl-2 order-2">
                    <div class="sidebar">
                        <div class="sidebar-right">
                           
                            <div class="builder-page-heading-main">
                                <h1>More News & Updates</h1>
                                <hr>
                            </div>
                            <!--1st News  starts-->
                            @foreach ($news_list as $key)
                            <div class="col-md-12">
                                <div class="amwd-news-post-content">
                                    <div class="amwd-news-post-heading">
                                        <div class="amwd-news-post-image">
                                            <a href="{{ url('news-event/'.$key->slug) }}"><img src="{{ url('uploads/news/'.$key->image) }}" alt="{{$key->img_alt}}"> </a>
                                        </div>
                                    </div>
                                    <div class="amwd-news-post-text">
                                        <div class="amwd-news-post-text-inner">
                                            <div class="amwd-news-post-text-main">
                                                <h4 class="entry-title amwd-news-post-title">
                                                    <a href="{{ url('news-event/'.$key->slug) }}">{{$key->title}}</a>
                                                </h4>
                                                <div class="amwd-news-post-excerpt-holder">
                                                    <p class="amwd-news-post-excerpt">{{$key->short_description}}</p>
                                                </div>
                                                <div class="amwd-news-post-read-more-button">
                                                    <a href="{{ url('news-event/'.$key->slug) }}" class="amwd-news-btn amwd-news-btn-medium amwd-news-btn-simple amwd-news-btn-icon amwd-news-blog-list-button">
                                                        <span class="amwd-news-btn-text">READ MORE</span> <span><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
                                                        <span class="amwd-news-icon-font-elegant arrow_carrot-2right "></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            <!--1st News Stop-->
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Listing Filter ends-->
</main>
@endsection