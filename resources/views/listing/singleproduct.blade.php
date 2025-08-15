@extends('layouts.app')

@section('content')
<section class="breadcrumb_area"
    style="background: url({{ asset('assets/img/breadcrumb/breadcrumb-bg-3.jpg') }})">
    <div class="container">
        <div class="breadcrumb_inner">
            <h3>AGRI SHOP</h3>
            <div class="link">
                <a href="http://127.0.0.1:8000/">Home</a>
                <a href="#">Shop</a>
            </div>
        </div>
    </div>
</section>


<section class="product_details_area p_100">
    <div class="container">
        <div class="row product_details_inner">
            <div class="col-lg-8">
                <div class="product_details_left">
                    <div class="price_title d-flex justify-content-between">
                        <div class="left">
                            <h3>{{ $products->product_title }}</h3>
                            <div class="d-flex" style="    transform: translateY(2px);">
                                <!-- <div class="star-rating"></div> -->
                                <div class="fa fa-eye" style="    line-height: 27px; transform: translateX(5px);"></div>

                            </div>
                        </div>
                        <div class="right">
                            <h4>${{ $products->product_price }}</h4>
                        </div>
                    </div>

                    <div class="product_d_slider">
                        <div class="product_main_slider">
                            <div class="item">
                                <img src="http://127.0.0.1:8000/storage/app/{{ $products->product_image }}"
                                    alt>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="product_list_right">
                    <a class="main_btn red popup-with-zoom-anim" href="#offerPopup">Make an Offer Price</a>
                    <ul class="nav flex-column">
                        <li><a href="#"></i>Date <span>14 June 2023</span></a></li>
                        <li><a href="#"></i>Availability <span>YES</span></a></li>
                        <li><a href="#">Product type <span>Wheat</span></a></li>
                        <li><a href="#">Category <span>Agriculture</span></a></li <li><a href="#">Return Policy
                            <span>Acceptable</span></a></li>
                        <li><a href="#">Rent Time Period <span>1 Month</span></a></li>
                        <li><a href="#">Final Cost <span> $50</span></a></li>
                        <label for="">Product Discription</label>
                        <div class="discription" id="dic"
                            style="width: 100%;min-height: 68px;background-color: white;margin-bottom: 10px;"></div>

                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>







<div class="search_area zoom-anim-dialog mfp-hide" id="test-search">
    <div class="search_box_inner">
        <h3>Search</h3>
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Enter search keywords">
            <span class="input-group-btn">
                <button class="btn btn-default" type="button"><i class="icon icon-Search"></i></button>
            </span>
        </div>
    </div>
</div>

<div class="main_contact_inner form_container zoom-anim-dialog mfp-hide" id="getinfoPopup">
    <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
        <h2><img src="img/icon/flag-2.png" alt>Get Information</h2>
    </div>
    <form class="row contact_form" action="https://droitthemes.com/html/motodeal/contact_process.php" method="post"
        id="contactForm" novalidate="novalidate">
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
        </div>
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="number" name="number" placeholder="Phone">
        </div>
        <div class="form-group col-md-4">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email">
        </div>
        <div class="form-group col-md-12">
            <textarea class="form-control" name="message" id="message" rows="1" placeholder="Message"></textarea>
        </div>
        <div class="form-group col-md-12">
            <button type="submit" value="submit" class="btn submit_btn red form-control">Request Information</button>
        </div>
    </form>
    <div id="success">Your message succesfully sent!</div>
    <div id="error">Opps! There is something wrong. Please try again</div>
</div>
<div class="main_contact_inner form_container zoom-anim-dialog mfp-hide" id="bookPopup">
    <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
        <h2><img src="img/icon/flag-2.png" alt>Book Test Drive</h2>
    </div>
    <form class="row contact_form" action="#" method="post">
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
        </div>
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="number" name="number" placeholder="Phone">
        </div>
        <div class="form-group col-md-4">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email">
        </div>
        <div class="form-group col-lg-4">
            <input type="text" class="form-control" id="model" name="model" placeholder="Model">
        </div>
        <div class="form-group col-lg-4">
            <div class="find_item">
                <select class="nice_select">
                    <option value="1">Select Brand</option>
                    <option value="2">Select Brand</option>
                    <option value="3">Select Brand</option>
                </select>
            </div>
        </div>
        <div class="form-group col-lg-4">
            <div class="input-group date" id="datetimepicker3" data-target-input="nearest">
                <div class="text_div">
                    Select Date
                </div>
                <div class="input-group-append" data-target="#datetimepicker3" data-toggle="datetimepicker">
                    <div class="input-group-text click_1"><i class="icon-calendar_2"></i></div>
                </div>
                <input type="text" class="form-control datetimepicker-input input_1" data-target="#datetimepicker3"
                    data-toggle="datetimepicker" />
            </div>
        </div>
        <div class="form-group col-md-12">
            <button type="submit" value="submit" class="btn submit_btn red form-control">Request Information</button>
        </div>
    </form>
</div>
<div class="main_contact_inner rate_container zoom-anim-dialog mfp-hide rate">
    <div class="flag_center_title">
        <h2>Rate your experience</h2>
    </div>
    <form class="row contact_form" action="#" method="post">
        <div class="form-group col-md-12">
            <div class="rating">
                <label>
                    <input type="radio" name="stars" value="1">
                    <span class="icon">★</span>
                </label>
                <label>
                    <input type="radio" name="stars" value="2">
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                </label>
                <label>
                    <input type="radio" name="stars" value="3">
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                </label>
                <label>
                    <input type="radio" name="stars" value="4">
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                </label>
                <label>
                    <input type="radio" name="stars" value="5">
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                    <span class="icon">★</span>
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
        </div>
        <div class="form-group col-md-12">
            <input type="email" class="form-control" id="email" name="email" placeholder="Email">
        </div>
        <div class="form-group col-lg-12">
            <div class="find_item">
                <select class="nice_select">
                    <option value="1">Select Topic</option>
                    <option value="2">Select Topic</option>
                    <option value="3">Select Topic</option>
                </select>
            </div>
        </div>
        <div class="form-group col-md-12">
            <textarea class="form-control" name="review" id="review" rows="1" placeholder="Your Review"></textarea>
        </div>
        <div class="form-group col-md-12">
            <button type="submit" value="submit" class="btn submit_btn red form-control">Submit Review</button>
        </div>
    </form>
</div>
<div class="main_contact_inner form_container zoom-anim-dialog mfp-hide" id="offerPopup">
    <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
        <h2><img src="img/icon/flag-2.png" alt>Make an Offer</h2>
    </div>
    <form class="row contact_form" action="#" method="post">
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
        </div>
        <div class="form-group col-md-4">
            <input type="text" class="form-control" id="number" name="number" placeholder="Phone">
        </div>
        <div class="form-group col-md-4">
            <input type="number" class="form-control" id="price" name="price" placeholder="Trade Price">
        </div>
        <div class="form-group col-md-12">
            <textarea class="form-control" name="message" id="message" rows="1" placeholder="Message"></textarea>
        </div>
        <div class="form-group col-md-12">
            <button type="submit" value="submit" class="btn submit_btn red form-control">Submit Offer</button>
        </div>
    </form>
</div>


@endsection
