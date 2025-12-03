<!DOCTYPE html>
<html lang="en">
  <head>
    <title>AT-TRAVEL - {{ $title }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Alex+Brush" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- CSS Files - Menu riêng -->
    <link rel="stylesheet" href="{{ asset('clients/css/menu-style.css') }}">
    
    <!-- CSS Files - Banner riêng -->
    <link rel="stylesheet" href="{{ asset('clients/css/banner-style.css') }}">

    <link rel="stylesheet" href="{{ asset('clients/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/animate.css') }}">
    
    <link rel="stylesheet" href="{{ asset('clients/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ asset('clients/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('clients/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('clients/css/bootstrap-datepicker.css') }}">
    

    
    <link rel="stylesheet" href="{{ asset('clients/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/login-css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/menu-tour/style.css') }}">
    
    <link rel="stylesheet" href="{{ asset('clients/css/tour-css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/custom.css') }}">
     <link rel="stylesheet" href="{{ asset('clients/css/tourdetail-css/style.css') }}">
     <link rel="stylesheet" href="{{ asset('clients/css/tourdetail-css/custom.css') }}">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('clients/css/check-out/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/information/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/booking-success/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/booking-history/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/destination-simple/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/banner/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/css/tour/style.css') }}">
<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  </head>
  <body>
    
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">AT Tour.</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="oi oi-menu"></span> Menu
      </button>

      <div class="collapse navbar-collapse" id="ftco-nav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item active"><a href="{{ route('home') }}" class="nav-link">Trang chủ</a></li>
          <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">Giới thiệu</a></li>           
              <li class="nav-item menu-item-has-children dropdown du-lich">
                    <a href="#" class="nav-link">Du lịch</a>
                <div class="mega-menu-dropdown">
                    <div class="mega-menu-inner">
                        <div class="menu-column">
                            <h3 class="column-title">Miền Bắc</h3>
                            <ul class="country-list">
                               <li><a href="{{ route('tour.hanoi') }}">Hà Nội</a></li>
                              <li><a href="{{ route('tour.sapa') }}">SaPa</a></li>
                              <li><a href="{{ route('tour.taxua') }}">Tà Xùa</a></li>
                              <li><a href="{{ route('tour.halong') }}">Vịnh Hạ Long</a></li>
                              <li><a href="{{ route('tour.halan') }}">Hà Lan</a></li>
                              <li><a href="{{ route('tour.mien-bac') }}" class="view-all">Xem tất cả</a></li>
                            </ul>
                        </div>

                        <div class="menu-column">
                            <h3 class="column-title">Miền Trung</h3>
                            <ul class="country-list">
                                <li><a href="{{ route('tour.hue') }}">Cố Đô Huế</a></li>
                                <li><a href="{{ route('tour.hoian') }}">Phố Cổ Hội An</a></li>
                                <li><a href="{{ route('tour.dalat') }}">Đà Lạt</a></li>
                                <li><a href="{{ route('tour.nhatrang') }}">Nha Trang</a></li>
                                <li><a href="{{ route('tour.danang') }}">Đà Nẵng</a></li>
                                <li><a href="{{ route('tour.mien-trung') }}" class="view-all">Xem tất cả</a></li>
                            </ul>
                        </div>
                        
                        <div class="menu-column">
                            <h3 class="column-title">Miền Nam</h3>
                            <ul class="country-list">
                                <li><a href="{{ route('tour.vungtau') }}">Vũng Tàu</a></li>
                                <li><a href="{{ route('tour.muine-phanthiet') }}">Mũi Né - Phan Thiết</a></li>
                                <li><a href="{{ route('tour.phuquoc') }}">Phú Quốc</a></li>
                                <li><a href="{{ route('tour.condao') }}">Côn Đảo</a></li>
                                <li><a href="{{ route('tour.cantho') }}">Cần Thơ</a></li>
                                <li><a href="{{ route('tour.mien-nam') }}" class="view-all">Xem tất cả</a></li>
                            </ul>
                        </div>
                        
                        

                    </div>
                </div>
            </li>
          <li class="nav-item"><a href="{{ route('tour') }}" class="nav-link">Điểm đến</a></li>
          <li class="dropdown"><a href="{{ route('blog') }}" class="nav-link">Tin tức</a>
           <ul>
                <li><a href="{{ route('blog-single') }}">Tin tức chi tiết</a></li>
              </ul>
          </li>
          <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Liên hệ</a>
          </li>
          
        </ul>
        <ul class="navbar-nav ml-auto">
          <li class="dropdown"><a href="#"><i class="icon-user me-2"></i>
           @if(session()->has('useName'))
                <span>Xin chào, {{ session('useName') }}</span>
            @endif
          </a>
            <ul>
              @if(session()->has('useName'))
                <!-- Hiển thị email từ session user nếu có -->
                @if(session()->has('user.email'))
                    <li class="user-email">{{ session('user.email') }}</li>
                @endif
                <li><a href="{{ route('information') }}">Thông tin cá nhân</a></li>
                <li><a href="{{ route('booking.history') }}">
                    <i class="fas fa-history"> </i> Lịch sử đặt 
                </a></li>
                <li><a href="{{ route('logout') }}">Đăng xuất</a></li>
            @else
                <li>
                    <a href="{{ route('login') }}" data-bs-toggle="modal" data-bs-target="#exampleModal">Đăng nhập</a>
                </li>
            @endif
            </ul>
          </li>
        </ul>

        
      </div>
    </div>
  </nav>
    <!-- END nav -->