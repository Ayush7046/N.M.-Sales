<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="ADMIN n.m. sales corporation." />
  <meta name="author" content=""/>

  <title>N.M. SALES:ADMIN Dashboard</title>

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
  <div>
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
          <nav class="navbar navbar-expand-lg custom_nav-container">
            <a class="navbar-brand navbar_brand_mobile" href="index.html"> N.M. <span>SALES</span> </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class=""> </span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <!-- <li class="nav-item active">
                  <a class="nav-link" href="{{route('index')}}">Home <span class="sr-only">(current)</span></a>
                </li> -->
                <li class="nav-item">
                  <a class="nav-link" href="{{route('service')}}">Products</a>
                </li>
                <!-- <li class="nav-item">
                  <a class="nav-link" href="contact.html">Contact Us</a>
                </li> -->
                <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Add Products
        </a>
        <div class="dropdown-menu dropdown-menu-end animate slideIn" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="{{ route('awonder') }}">Wonder</a>
          <a class="dropdown-item" href="{{ route('antech') }}">Ntech</a>
          <a class="dropdown-item" href="{{ route('acontech') }}">Contech</a>
          <a class="dropdown-item" href="{{ route('aaditya') }}">Aditya</a>
          <a class="dropdown-item" href="{{ route('amaxsell') }}">Maxsell</a>
          <a class="dropdown-item" href="{{ route('asunanda') }}">Sunanda</a>
        </div>
      </li>
      <li class="nav-item">
                  <a class="nav-link btn btn-danger" href="{{ route('logoutadmin') }}"> Logout</a>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
    </header><br>
    <!-- end header section -->
<div align=center><h1>welcome admin</h1></div><br><br>
<div align=center>
  <img src="images/adminside.png" height="200px" width="300px">
</div>
<x-footer/>