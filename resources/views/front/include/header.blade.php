<header class="header">
  <nav class="navbar navbar-static-top navbar-expand-lg header-sticky">
    <div class="container-fluid">
      <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target=".navbar-collapse"><i class="fas fa-align-left"></i></button>
      <a class="navbar-brand" href="{{url('/')}}">
        <img class="img-fluid" src="{{ url('assets/front/images/logo.png') }}" alt="logo">
      </a>
      <div class="navbar-collapse collapse justify-content-center">
        <ul class="nav navbar-nav">
          <li class="nav-item dropdown active">
            <a class="nav-link" href="{{url('/')}}" >Home</a>
          </li>
          <li class="dropdown nav-item">
            <a href="{{url('about-us')}}" class="nav-link">About Us</a>

          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Properties<i class="fas fa-chevron-down fa-xs"></i>
            </a>
            <ul class="dropdown-menu">
              @php
                $property_type = get_property_type();
              @endphp  
              @foreach ($property_type as $pt)
                <li><a href="{{url('property/'.$pt->slug)}}" class="dropdown-item">{{$pt->title}}</a></li>
              @endforeach
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Explore More <i class="fas fa-chevron-down fa-xs"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item"  href="{{url('blogs')}}">Blogs</a></li>
              <?php /*<li><a class="dropdown-item" href="{{url('builder')}}">Developers</a></li>*/ ?>
              <li><a class="dropdown-item" href="{{url('gallery')}}">Events</a></li>
              <li><a class="dropdown-item" href="{{url('news-events')}}">CSR</a></li>
              <li><a class="dropdown-item" href="{{url('awards-recognition')}}">Awards & Recognition</a></li>
            </ul>
          </li>
                    <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{url('life-at-coming-key')}}" aria-haspopup="true" aria-expanded="false">
              Life at Coming Keys
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{url('career')}}" aria-haspopup="true" aria-expanded="false">
              Career
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{url('contact-us')}}" aria-haspopup="true" aria-expanded="false">
              Contact Us
            </a>

          </li>
        </ul>
      </div>
      <div class="d-block d-md-flex align-items-center">
        <div class="call me-4 d-inline-block">

        </div>

        <div class="add-listing d-none d-sm-block">
          <a class="text-white" href="tel:93-5555-8585"><i class="fa fa-phone me-2 fa fa-flip-horizontal"></i> +91 93-5555-8585 </a>
        </div>
      </div>
    </div>
  </nav>
</header>
<!--=================================
 header -->