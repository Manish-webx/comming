@extends('front.include.master')

@section('content')
<section class="page-title bg-holder bg-overlay-black-50" style="background: url({{ url('assets/front/images/bg/01.jpg') }});">
  <div class="container">
    <div class="row justify-content-center position-relative">
      <div class="col-lg-6 text-center">
        <div class="h1 text-white">Blogs</div>
        <p class="text-white lead">Let success motivate you. Find a picture of what epitomizes success to you and then pull it out when you.</p>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item active">/ Blogs</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>

<section class="space-ptb">
   <div class="container">
      <div class="row">
	  <div class="col-lg-8 mt-lg-0 mt-5">
            <div class="blog-detail">
               <div class="blog-post-02 mb-0">
                  <div class="blog-post-title mt-0">
                     <h1 class="h2">{{ $blog->title }}</h1>
                  </div>
                  <div class="blog-post-footer border-0 justify-content-start">
                     <div class="blog-post-time ms-0">
                        <a href="#"> <i class="far fa-clock"></i>{{date('M d,Y', strtotime($blog->created_at))}}</a>
                     </div>
                     <div class="blog-post-author">
                        <span> <a href="#"> <i class="far fa-user"></i> By Admin</a> </span>
                     </div>
                  </div>
                  <div class="blog-post-image">
                     <img class="img-fluid mb-4" src="{{ url('uploads/blog/'.$blog->image) }}" alt="{{$blog->img_alt}}">
                  </div>
                  <div class="blog-post-content border-0">
                     <div class="blog-post-description">
                        <div class="text-primary d-block lead my-3" style="color:#a3a3a3 !important;">{!! html_entity_decode($blog->description) !!}</div>
                     </div>
                     
					 <div class="mt-4">
                  <h5 class="mb-4">Related Post</h5>
                  <div class="row">
                    <div class="col-12">
                      <div class="owl-carousel owl-loaded owl-drag" data-nav-dots="true" data-items="2" data-md-items="2" data-sm-items="1" data-xs-items="1" data-xx-items="1" data-space="15">
                        
                        
                        
                      <div class="owl-stage-outer">
						<div class="owl-stage" style="transform: translate3d(-1582px, 0px, 0px); transition: all 1s ease 0s; width: 2769px;">
						@foreach ($recent_blogs as $key)
					<div class="owl-item cloned" style="width: 380.5px; margin-right: 15px;"><div class="item">
					<div class="col-lg- mb-4">
            <div class="listing-item">
                <a href="{{url('blog/'.$key->slug)}}.html">
                <div class="listing-image bg-overlay-half-bottom">
                    <img class="img-fluid" src="{{ url('uploads/blog/'.$key->image) }}" alt="{{$key->img_alt}}" style="height:250px;">
                </div>
                </a>
              <div class="listing-details">
                <div class="listing-details-inner">
                  <div class="listing-title">
                    <h6 style="margin-bottom: 10px;"><a href="{{url('blog/'.$key->slug)}}.html">{!! Str::words($key->title, 10, ' ...') !!}</a></h6>
                  </div>
                  <div class="listing-rating-call">
                    <a class="listing-call" style="margin-left: 0px;"><i class="fas fa-clock"></i> {{date('F d,Y', strtotime($key->created_at))}}</a>
                  </div>
                </div>
                <div class="listing-bottom">
                  <a class="listing-loaction"> <i class="fas fa-user"></i> By Admin</a>
                  <a href="{{url('blog/'.$key->slug)}}.html" class="listing-open">View Details</a>
                </div>
              </div>
            </div>
          </div>
                        </div>
					</div>
					@endforeach
					</div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><i class="fas fa-chevron-left"></i></button><button type="button" role="presentation" class="owl-next"><i class="fas fa-chevron-right"></i></button></div></div>
                    </div>
                  </div>
                  
                </div>
                     
                  </div>
               </div>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="blog-sidebar sidebar">
               <div class="widget">
                  <div class="widget-title bg-primary">
                     <h6 class="mb-0 text-white"><i class="fas fa-search"></i> Search</h6>
                  </div>
                  <div class="widget-content">
				  <form action="{{url('blogs')}}">
                     <div class="search">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control"  name="q" placeholder="Search.." value="{{isset($_GET['q'])?$_GET['q']:''}}">
                     </div>
					 
                  </div>
               </div>

               
               <div class="widget">
                  <div class="widget-title bg-primary">
                     <h6 class="mb-0 text-white"><i class="fas fa-angle-double-right"></i> Popular Topic</h6>
                  </div>
                  <div class="widget-content">
                     <ul class="list-unstyled list-style mb-0">
					 @foreach ($category as $key)
                           <li><a href="{{url('blogs?category='.$key->id)}}">{{ $key->title }} <span>{{$key->blog_count}}</span></a></li>
                           @endforeach
                     </ul>
                  </div>
               </div>
               <div class="widget">
                  <div class="widget-title bg-primary">
                     <h6 class="mb-0 text-white"><i class="far fa-envelope"></i> Social Share</h6>
                  </div>
                  <div class="widget-content">
                     <div class="social">
                        <ul class="list-unstyled">
                           <li class="facebook">
                              <a href="https://www.facebook.com/sharer/sharer.php?u={{url('blog/'.$blog->slug)}}.html" target="_blank"> <i class="fab fa-facebook-f me-3"></i>Facebook</a>
                           </li>
                           <?php /*<li class="twitter">
                              <a href="https://twitter.com/intent/tweet?text={{url('blog/'.$blog->slug)}}.html" target="_blank"> <i class="fab fa-twitter me-3"></i>twitter</a>
                           </li> */ ?>
                           <li class="linkedIn">
                              <a href="https://www.linkedin.com/sharing/share-offsite/?url={{url('blog/'.$blog->slug)}}.html" target="_blank"> <i class="fab fa-linkedin-in me-3"></i>linkedIn</a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               @if(!empty($blog->tags))
                                     @php
                                        $tags = (!empty($blog->tags))?explode(',', $blog->tags):array();
                                    @endphp
               <div class="widget mb-0">
                  <div class="widget-title bg-primary">
                     <h6 class="mb-0 text-white"><i class="fas fa-tag"></i> Popular Tags</h6>
                  </div>
                  <div class="widget-content">
                     <div class="popular-tag">
                        <ul class="list-unstyled mb-0">
						@foreach ($tags as $key)
                                      <li><a href="javascript:void(0);" >{{$key}}</a></li>
                                   @endforeach  
                        </ul>
                     </div>
                  </div>
               </div>
			   @endif
            </div>
         </div>
         
      </div>
   </div>
</section>
@endsection