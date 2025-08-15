<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AgriZone') }}</title>


    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">


    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="img/favicon-green.png" type="image/png">


    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/icomoon-icon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/themify-icon/themify-icons.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/vendors/datetimepicker/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/vendors/nice-select/css/nice-select.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/vendors/owl-carousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/country-selector/dd.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/country-selector/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/popup/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/animate-css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">


</head>



<body data-scroll-animation="true">
    <div class="preloader">
        <div class="main-loader">
            <span class="loader1"></span>
            <span class="loader2"></span>
            <span class="loader3"></span>
        </div>
    </div>

    <header class="header_area menu_two menu_nine">
        <div class="top_menu_nine">
            <div class="container">
                <div class="top_menu_inner d-flex justify-content-between">
                    <div class="left">
                        <div class="flag_drop">
                            <div class="selector">
                                <select class="language_drop" name="countries" id="countries" style="width:300px;">
                                    <option value="yt" data-image="img/icon/flag-1.png" data-imagecss="flag yt"
                                        data-title="English">ENG</option>


                                </select>
                            </div>
                        </div>
                        <select class="nice_select">
                            <!-- <option value="0">Location</option> -->
                            <option value="1">American (USD)</option>
                            <option value="2">Germany (EUR)</option>
                            <option value="2">England (GBP)</option>
                        </select>
                    </div>
                    <div class="right">
                        <ul class="nav">
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="middle_menu">
            <div class="container">
                <div class="middle_menu_inner d-flex justify-content-between">
                    <div class="left">
                        <!-- <a class="navbar-brand" href="index.html"><img src="{{ asset('assets/img/logo-tractor.png') }}" srcset="{{ asset('assets/img/logo-tractor-2x.png 2x') }}" alt="bar"></a> -->
                        <a class="navbar-brand" href="index.html"><img
                                src="{{ asset('assets/img/Agrilogo.png') }}" srcset="{{ asset('assets/img/Agrilogo.png') }}"
                                alt="bar"></a>
                    </div>
                    <div class="right">
                        <div class="media">
                            <div class="d-flex">
                                <i class="icon-phone1"></i>
                            </div>
                            <div class="media-body">
                                <a href="tel:01676790690">+92 312 3457890</a>
                                <p>Call us anytime</p>
                            </div>
                        </div>
                        <div class="media">
                            <div class="d-flex">
                                <i class="icon-envelop"></i>
                            </div>
                            <div class="media-body">
                                <a href=""><span class="__cf_email__"
                                        data-cfemail="bad9d5d4cedbd9cefadbd8d9de94d9d5d7">[Agrizone123@gmail.com]</span></a>
                                <p>Mail us for help</p>
                            </div>
                        </div>
                        <div class="media">
                            <div class="d-flex">
                                <i class="icon-map_marker"></i>
                            </div>
                            <div class="media-body">
                                <h6>Saiwal Punjab ,Pakistan</h6>
                                <p>Our Location</p>
                            </div>
                        </div>
                        <a class="main_btn" href="{{route('login')}}">Login</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="main_menu">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <a class="navbar-brand" href="index.html"><img src="img/logo-tractor-green.png"
                            srcset="img/logo-tractor-green-2x.png 2x" alt="bar"></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="nav navbar-nav menu_nav mr-auto">
                            <li class="dropdown mega_menu active">
                                <a class="dropdown-toggle" data-toggle="dropdown" href="http://127.0.0.1:8000/" role="button"
                                    aria-haspopup="true" aria-expanded="false">Home</a>

                            </li>

                            <li><a href="{{ route('faqpage') }}">About Us</a></li>
                            <li class="dropdown submenu">
                                <a href="{{ route('view_sale') }}" role="button">Testimonials</a>
                            </li>
                            <li class="dropdown submenu">
                                <a class="dropdown-toggle" data-toggle="dropdown" href="{{ route('view_rentals') }}" role="button"
                                    aria-haspopup="true" aria-expanded="false">Rent on</a>
                            </li>

                            <li class="dropdown submenu">
                                <a href="{{ route('learnpage') }}">Learn</a>

                            </li>
                            <li><a href="{{ route('contactpage') }}">Contact</a></li>
                        </ul>
                        <ul class="nav navbar-nav navbar-right">
                            <!-- <li class="search_icon"><a class="cart cart_bag_btn" href="#"><i class="icon-bag"></i></a></li> -->
                            <li class="search_icon"><a class="cart cart_bag_btn" href="#"><img
                                        src="img/icon/locationtop.png" alt=""></a></li>
                            <li class="search_icon"><a class="search popup-with-zoom-anim" href="#test-search"><i
                                        class="icon-search1"></i></a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>



</body>

</html>
