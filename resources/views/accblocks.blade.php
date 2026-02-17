<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="building materials,construction material,aac blocks,bricks" />
  <meta name="description" content="Elevate your construction with AAC blocks – the ultimate in lightweight, eco-friendly building materials. Our AAC blocks offer superior insulation, durability, and sustainability. Discover the future of construction with these innovative, versatile building blocks." />
  <meta name="author" content=""/>


  <title>N.M. SALES:Wonder</title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha256-mLBIhmBvigTFWPSCtvdu6a76T+3Xyt+K571hupeFLg4=" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />
</head>

<body class="sub_page">
  <div >
    <!-- header section strats -->
    <header class="header_section">
      <div class="header_top">
        <div class="container-fluid header_top_container">
          <a class="navbar-brand " href="index.html"><div class="animate__animated animate__backInLeft"> N.M. <span>SALES</span> </a></div>
          <div class="contact_nav animate__animated animate__slideInDown">
            <a href="tel:+91 9824285321">
              <i class="fa fa-phone" aria-hidden="true"></i>
              <span>
                Call : +91 9824285321
              </span>
            </a>
            <a href="mailto:nm.sales.jnd@gmail.com">
              <i class="fa fa-envelope" aria-hidden="true"></i>
              <span>
              nm.sales.jnd@gmail.com
              </span>
            </a>
          </div>
          <!-- <div class="social_box">
            <a href="">
              <i class="fa fa-facebook" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-twitter" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-linkedin" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-instagram" aria-hidden="true"></i>
            </a>
          </div> -->
        </div>
      </div>
      <div class="header_bottom">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container ">
            <a class="navbar-brand navbar_brand_mobile" href="index.html"> N.M. <span>SALES</span> </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav  ">
                <li class="nav-item active">
                  <a class="nav-link" href="{{route('index')}}">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{route('service')}}">Products</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{route('about')}}"> About</a>
                </li>
                <!-- <li class="nav-item">
                  <a class="nav-link" href="contact.html">Contact Us</a>
                </li> -->
             
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header>
    <!-- end header section -->
  </div>
<!-- product section -->


<section class="service_section1 layout_padding animate__slideInLeft animate__animated">
  <div class="container ">
    <div class="heading_container heading_center">
      <div class="animate__animated animate__pulse animate__infinite">
        <h1><span>ACC Blocks</span></h1>
      </div>
    </div>
    <div class="row">
    <?php
            $data = App\Models\wonder::get();
        ?>
@foreach($data as $insert)
      <div class="col-sm-6 col-md-4">
          <div class="box1 ">
            <div class="img-box1 animate__animated animate__fadeIn animate__delay-1s	">
              <img src="{{asset('images/wonder/'.$insert->image)}}" alt="wonder-product" width="300px" height="90px" style="margin-bottom:10px"/>
            </div>
            <div class="detail-box1">
              <h5>
                {{$insert['name']}}
              </h5>
              <p>
                {{$insert['description']}}
            </p>
            </div>
          </div>
      </div>
      @endforeach
  </div>
</section>
<!-- end product section -->

  <x-footer/>
  