@extends('layouts.app')
@section('content')
<section class="find_car_area">
    <div class="container">
    <div class="find_car_inner">
    <h2 class="wow animated fadeInUp" data-wow-delay="0.2s">Empowering Agriculture</h2>
    <p class="wow animated fadeIn" data-wow-delay="0.3s">Growing the future with Agrizone - Your ultimate agribusiness destination</p>
    <div class="search_car_box wow animated fadeInUp" data-wow-delay="0.4s">
    <div class="search_car_item">
    <input type="text" class="form-control" placeholder="What You are Looking for...">
    </div>
    <div class="search_car_item">
    <div class="form-group">
    <div class="input-group date" id="datetimepicker3" data-target-input="nearest">
    <div class="input-group-append" data-target="#datetimepicker3" data-toggle="datetimepicker">
    <div class="input-group-text click_1"><i class="icon-calendar_2"></i></div>
    </div>
    <div class="text_div">
    Thu 8/22 <span>9.00 am</span>
    </div>
    <input type="text" class="form-control datetimepicker-input input_1" data-target="#datetimepicker3" data-toggle="datetimepicker" />
    </div>
    </div>
    </div>
    <div class="search_car_item">
    <div class="form-group">
    <div class="input-group time" id="datetimepicker4" data-target-input="nearest">
    <div class="input-group-append" data-target="#datetimepicker4" data-toggle="datetimepicker">
    <div class="input-group-text client_2"><i class="icon-calendar_2"></i></div>
    </div>
    <div class="text_div">
    Thu 8/22 <span>9.00 am</span>
    </div>
    <input type="text" class="form-control datetimepicker-input input_2" data-target="#datetimepicker4" data-toggle="datetimepicker" />
    </div>
    </div>
    </div>
    <div class="search_car_item">
    <button class="submit_btn" type="button">Search me</button>
    </div>
    </div>
    </div>
    </div>
    </section>


    <section class="choose_area p_100">
    <div class="container">
    <div class="single_title text-center wow animated fadeInUp" data-wow-delay="0.2s">
    <h2>Why Choose <span>AgriZone</span></h2>
    </div>
    <div class="row choose_inner2 justify-content-center">
    <div class="col-lg-4 col-sm-6">
    <div class="choose_item wow animated fadeIn" data-wow-delay="0.2s">
    <div class="icon">
    <!-- <i class="icon-rent"></i> -->
    <img src="{{ asset ('assets/img/icon/tractor.png') }}" alt="">
    </div>
    <h4>Biggest Rental Service</h4>
    <p>Your trusted source for quality agricultural products and services </p>
    </div>
    </div>
    <div class="col-lg-4 col-sm-6">
    <div class="choose_item wow animated fadeIn" data-wow-delay="0.4s">
    <div class="icon">
    <!-- <i class="icon-web"></i> -->
    <img src="{{ asset ('assets/img/icon/location.png') }}" alt="">
    </div>
    0<h4>All in one Platform</h4>
    <p>Unlocking the potential of agriculture through innovation and direct access </p>
    </div>
    </div>
    <div class="col-lg-4 col-sm-6">
    <div class="choose_item wow animated fadeIn" data-wow-delay="0.6s">
    <div class="icon">
    <!-- <i class="icon-rating"></i> -->
    <img src="{{ asset ('assets/img/icon/3d-leaf.png') }}" alt="">
    </div>
    <h4>Rated by 3.5 million Users</h4>
    <p>Elevating farming experiences with a sustainable approach. </p>
    </div>
    </div>
    </div>
    </div>
    </section>

    <section class="tractor_quickly_area">
        <div class="container">
        <div class="quickly_text_part">
        <h3>Sell & Buy <span>Products</span> Quickly and Easily</h3>
        <p>Effortlessly sell and buy agricultural products with our intuitive platform. <br> Streamline your transactions and save time with our user-friendly interface.</p>
        <a class="main_btn" href="#">Get Started</a>
        </div>
        <div class="quickly_item_inner">
        <div class="row">
        <div class="col-lg-3 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.2s">
        <div class="quickly_item">
        <div class="media">
        <div class="d-flex">
        <!-- <i class="icon-free_delivery"></i> -->
        <img src="{{ asset ('assets/img/icon/chat.png') }}" alt="">
        </div>
        <div class="media-body">
        <h4>Quick Buying</h4>
        <p>To entire Counrty</p>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-3 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.4s">
        <div class="quickly_item">
        <div class="media">
        <div class="d-flex">
        <!-- <i class="icon-setting"></i> -->
        <img src="{{ asset('assets/img/icon/technical-support.png') }}" alt="">
        </div>
        <div class="media-body">
        <h4>Free Servicing</h4>
        <p>More than 2 years</p>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-3 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.6s">
        <div class="quickly_item">
        <div class="media">
        <div class="d-flex">
        <!-- <i class="icon-wallet"></i> -->
        <img src=" {{ asset ('assets/img/icon/deal.png') }}" alt="">
        </div>
        <div class="media-body">
        <h4>Easy Deals</h4>
        <p>Public dealings chat box</p>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-3 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.8s">
        <div class="quickly_item">
        <div class="media">
        <div class="d-flex">
        <!-- <i class="icon-gist"></i> -->
        <img src="{{ asset ('assets/img/icon/exchange.png') }}" alt="">
        </div>
        <div class="media-body">
        <h4>Fast Exchange</h4>
        <p>In every Product</p>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </section>

    <section class="find_us_area p_100">
    <div class="container">
    <div class="row find_us_inner">
    <div class="col-lg-6">
    <div class="find_us_text">
    <h2>Areas You Can <span>Find Us</span></h2>
    <p> With a focus on sustainability and productivity, we drive agricultural prosperity and foster community engagement in these areas. <br/> We provide comprehensive agricultural services to diverse sectors including given areas</p>
    <div class="list_finding">
    <ul class="nav flex-column">
    <li class="newyourk"><a href="#">Rural Farming </a></li>
    <li class="los"><a href="#">Suburban Zones</a></li>
    <li class="chicago"><a href="#">Rooftop Gardens</a></li>
    <li class="houston"><a href="#">Agri Cooperatives</a></li>
    <li class="phil"><a href="#">Homesteads</a></li>
    <li class="aiami"><a href="#">Small Farms</a></li>
    <li class="aiami"><a href="#">Organic Farming</a></li>
    </ul>

    <ul class="nav flex-column">
    <li class="diego"><a href="#">Educational Institutions</a></li>
    <li class="louis"><a href="#">Agricultural Programs</a></li>
    <li class="balti"><a href="#">Commercial Farming</a></li>
    <li class="balti"><a href="#"> Hydroponic Farms</a></li>
    <li class="balti"><a href="#"> Agricultural Research Centers</a></li>
    </ul>
    </div>
    </div>
    </div>
    <div class="col-lg-6">
    <div class="find_us_img">
    <img class="img-fluid wow animated fadeIn" data-wow-delay="0.4s" src="{{ asset('assets/img/find-map.png') }}" alt>
    <div class="marker_icon">
    <ul class="nav">
    <li class="newyourk"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="New York City"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="los"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Los Angeles"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="chicago"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Chicago"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="houston"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Chicago"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="phil"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Philadelphia"><img src=" {{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="aiami"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Miami"><img src=" {{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="at"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Atlanta"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="bostan"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Boston"><img src=" {{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="san"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="San Francisco"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="pho"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Phoenix"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="det"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Detroit"><img src=" {{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="seat"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Seattle"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="diego"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="San Diego"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="louis"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="St. Louis"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    <li class="balti"><a href="#" data-toggle="tooltip" data-placement="top" title data-original-title="Baltimore"><img src="{{ asset ('assets/img/icon/map-marker.png') }}" alt></a></li>
    </ul>
    </div>
    </div>
    </div>
    </div>
    </div>
    </section>


    <section class="car_drive_area p_100">
    <div class="container">
    <div class="single_title text-center wow animated fadeInUp" data-wow-delay="0.2s">
    <h2>Our Key <span>Agricultural</span> Domains</h2>
    </div>
    <div class="drive_item d-flex justify-content-between">
    <div class="left">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item">
    <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Crops</a>
    </li>
    <li class="nav-item">
    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Seeds</a>
    </li>
    <li class="nav-item">
    <a class="nav-link active" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Machinery</a>
    </li>
    <li class="nav-item">
    <a class="nav-link" id="sedan-tab" data-toggle="tab" href="#sedan" role="tab" aria-controls="sedan" aria-selected="false">Fruits/Vegetables</a>
    </li>
    <li class="nav-item">
    <a class="nav-link" id="cros-tab" data-toggle="tab" href="#cros" role="tab" aria-controls="cros" aria-selected="false">Pesticides/Fertilizers</a>
    </li>
    </ul>
    </div>
    <div class="right">
    <div class="hourly_toggle">
    <span>Usage:</span>
    <select class="nice_select">
    <option value="1">Hourly</option>
    <option value="2">Time</option>
    <option value="3">Secand</option>
    </select>
    </div>
    </div>
    </div>
    <div class="drive_product_view">
    <div class="tab-content" id="myTabContent">
    <div class="tab-pane fade" id="home" role="tabpanel" aria-labelledby="home-tab">
    <div class="car_drive_slider owl-carousel">
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/rice.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Rice</h3></a>
    <h4>$28/KG</h4>
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/wheat.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Wheat</h3></a>
    <h4>$26/KG</h4>
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/bean1.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Beans</h3></a>
    <h4>$10/KG</h4>
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/corn.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Corn</h3></a>
    <h4>$8/kg</h4>
    </div>

    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
    <div class="car_drive_slider owl-carousel">
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/syngenta.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Syngenta AG</h3></a>
    <!-- <h4>$8/hr</h4> -->
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/monsanto.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Monsanto</h3></a>
    <!-- <h4>$6/hr</h4> -->
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <!-- <a href="product-details.html"><img src="img/product/car-product-3.png" alt></a> -->
    <a href="product-details.html"><img src="{{ asset ('assets/https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8OnQiTxm4ddCQlb04SeLwoARU2RcyDu_nQpbeZnI7J4wcvN2fKW2EQpghfWwZLU1yX-Q&usqp=CAU') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Bayer CropScience</h3></a>
    <!-- <h4>$10/hr</h4> -->
    </div>
    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/corteva.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Corteva</h3></a>
    <h4>$8/hr</h4>
    </div>

    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="tab-pane fade show active" id="contact" role="tabpanel" aria-labelledby="contact-tab">
    <div class="car_drive_slider owl-carousel">
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/percision.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Precision Planting
    </h3></a>
    <h4>$8/hr</h4>
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/deere.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>John Deere</h3></a>
    <h4>$6/hr</h4>
    </div>

    </div>0
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/trimbler.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Trimble Agriculture</h3></a>
    <h4>$10/hr</h4>
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/harvester.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Combine Harvester</h3></a>
    <h4>$8/hr</h4>
    </div>

    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="tab-pane fade" id="sedan" role="tabpanel" aria-labelledby="sedan-tab">
    <div class="car_drive_slider owl-carousel">
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/tomato.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Tomato</h3></a>
    <h4>$8/kg</h4>
    </div>
    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/onion.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Onion</h3></a>
    <h4>$6/kg</h4>
    </div>
    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/banana.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Bananas</h3></a>0
    <h4>$10/kg</h4>
    </div>
    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/grapes.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Grapes</h3></a>
    <h4>$8/hr</h4>
    </div>

    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="tab-pane fade" id="cros" role="tabpanel" aria-labelledby="cros-tab">
    <div class="car_drive_slider owl-carousel">
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/bayer.jpg') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Bayer CropScience</h3></a>
    <!-- <h4>$8/hr</h4> -->
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/basf.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>BASF SE</h3></a>
    <!-- <h4>$6/hr</h4> -->
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/nuterient.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>Nutrien Ltd.</h3></a>
    <!-- <h4>$10/hr</h4> -->
    </div>

    </div>
    </div>
    </div>
    <div class="item">
    <div class="car_product_item">
    <div class="car_img">
    <a href="product-details.html"><img src="{{ asset ('assets/img/product/upl.png') }}" alt></a>
    </div>
    <div class="product_content">
    <div class="title d-flex justify-content-between">
    <a href="product-details.html"><h3>UPL LTD</h3></a>
    <h4>$8/hr</h4>
    </div>

    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </section>


    <section class="download_app_area">
    <div class="container">
    <div class="row">
    <div class="col-lg-5">
    <div class="mobile_img">
    <img class="wow animated fadeInUp" data-wow-delay="0.4s" src="{{ asset ('assets/img/mobile-1.jpg') }}" alt>
    <img class="wow animated fadeInUp" data-wow-delay="0.8s" src="{{ asset ('assets/img/mobile2.png') }}" alt>
    </div>
    </div>
    <div class="col-lg-7">
    <div class="download_text">
    <h3>Download Our App Now</h3>
    <p>Our app is coming soon to the Play Store, offering a convenient way to access a world of agricultural solutions. Stay tuned for the launch of our app and get ready to experience the power of agricultural convenience at your fingertips.</p>
    <a class="google wow animated fadeInLeft" data-wow-delay="0.4s" href="#"><img src="{{ asset ('assets/img/google-play.png') }}" alt></a>
    <a class="os wow animated fadeInLeft" data-wow-delay="0.6s" href="#"><img src="{{ asset ('assets/img/os.png') }}" alt></a>
    </div>
    </div>
    </div>
    </div>
    </section>

    <section class="taxi_latest_news p_100">
        <div class="container">
        <div class="leaf_title text-center wow animated fadeInUp" data-wow-delay="0.2s">
        <h2>Latest News</h2>
        </div>
        <div class="row taxi_l_news_inner justify-content-center">
        <div class="col-lg-4 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.2s">
        <div class="taxi_l_item green">
        <div class="taxi_img">
        <a href="single-blog.html"><img class="img-fluid" src="{{ asset ('assets/img/blog/taxi-latest-news/news1.png') }}" alt></a>
        <div class="taxi_date">
        <h6>20 <span>Aug</span></h6>
        </div>
        </div>
        <div class="taxi_text">
        <a href="single-blog.html"><h4>Recent reports show a significant increase in crop </h4></a>
        <p>Technological advancements are driving greater efficiency in precision agriculture methods.... </p>
        </div>
        </div>
        </div>
        <div class="col-lg-4 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.4s">
        <div class="taxi_l_item green">
        <div class="taxi_img">
        <a href="single-blog.html"><img class="img-fluid" src="{{ asset ('assets/img/blog/taxi-latest-news/news2.png') }}" alt></a>
        <div class="taxi_date">
        <h6>20 <span>Aug</span></h6>
        </div>
        </div>
        <div class="taxi_text">
        <a href="single-blog.html"><h4>The impact of climate change on agriculture has prompted </h4></a>
        <p>The farm-to-table movement is reshaping consumer preferences for locally produce... </p>
        </div>
        </div>
        </div>
        <div class="col-lg-4 col-sm-6 wow animated fadeInLeft" data-wow-delay="0.6s">
        <div class="taxi_l_item green">
        <div class="taxi_img">
        <a href="single-blog.html"><img class="img-fluid" src="{{ asset ('assets/img/blog/taxi-latest-news/news3.png') }}" alt></a>
        <div class="taxi_date">
        <h6>20 <span>Aug</span></h6>
        </div>
        </div>
        <div class="taxi_text">
        <a href="single-blog.html"><h4>Popularity of organic farming registered consumers prioritize</h4></a>
        <p>Smart irrigation systems are optimizing water usage and conserving resources in farming... </p>
        </div>
        </div>
        </div>
        </div>
        </div>
        </section>

    <section class="top_question_area p_100">
    <div class="container">
    <div class="single_title text-center wow animated fadeInUp" data-wow-delay="0.2s">
    <h2>Top <span>Questions</span></h2>
    </div>
    <div class="top_ques_inner">
    <div class="accordion" id="accordionExample">
    <div class="card">
    <div class="card-header" id="headingOne">
    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
    How can I create an account on Agrizone?
    <i class="icon-plus"></i>
    <i class="icon-minus"></i>
    </button>
    </div>
    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
    <div class="card-body">
        Creating an account on Agrizone is easy! Simply click on the "Sign Up" button, fill in the required information, and follow the prompts to complete the registration process. Once registered, you can start exploring and utilizing our platform.
    </div>
    </div>
    </div>
    <div class="card">
        <div class="card-header" id="headingTwo">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        Can I sell my own agricultural products on Agrizone?
        <i class="icon-plus"></i>
        <i class="icon-minus"></i>
        </button>
        </div>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
        <div class="card-body">
    hjkjhjkj
        </div>
        </div>
        </div>
    <div class="card">
    <div class="card-header" id="headingThree">
    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        How can I rent agricultural machinery and equipment through Agrizone?
    <i class="icon-plus"></i>
    <i class="icon-minus"></i>
    </button>
    </div>
    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
    <div class="card-body">
        Renting agricultural machinery and equipment is made easy on Agrizone. Browse through the available listings, select the desired machinery, specify the rental duration, and submit your request. The owner will review your request, and once approved, you can proceed with the rental agreement.
    </div>
    </div>
    </div>
    <div class="card">
    <div class="card-header" id="headingfour">
    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
        Are the products listed on Agrizone of high quality?
    <i class="icon-plus"></i>
    <i class="icon-minus"></i>
    </button>
    </div>
    <div id="collapsefour" class="collapse" aria-labelledby="headingfour" data-parent="#accordionExample">
    <div class="card-body">
        At Agrizone, we strive to ensure the quality of the products listed on our platform. We work closely with trusted suppliers and encourage customer reviews and feedback to maintain a high standard. However, we always recommend reviewing the product details, ratings, and customer reviews before making a purchase.
    </div>
    </div>
    </div>
    <div class="card">
    <div class="card-header" id="headingfive">
    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
        How can I contact customer support for assistance?
    <i class="icon-plus"></i>
    <i class="icon-minus"></i>
    </button>
    </div>
    <div id="collapsefive" class="collapse" aria-labelledby="headingfive" data-parent="#accordionExample">
    <div class="card-body">
        If you have any questions or need assistance, our customer support team is here to help. You can reach us through the "Contact Us" page on our website, where you can fill out a form with your inquiry. We will respond to your query as soon as possible and provide the necessary support.
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </section>

    @endsection
