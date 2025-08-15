@extends('layouts.app')

@section('content')
<section class="main_slider_area tractor_slider_area">
    <div class="main_slider tractor_slider">
        <div class="slider_item">
            <div class="image_overlay" style="background: url({{ asset('assets/img/home-slider/tractor-slider-1.jpg') }}) no-repeat;">
            </div>
        </div>
        <div class="slider_item">
            <div class="image_overlay" style="background: url({{ asset('assets/img/home-slider/tractor-slider-2.jpg') }}) no-repeat;">
            </div>
        </div>
        <div class="slider_item">
            <div class="image_overlay" style="background: url({{ asset('assets/img/home-slider/tractor-slider-3.jpg') }}) no-repeat;">
            </div>
        </div>
        <div class="slider_item">
            <div class="image_overlay" style="background: url({{ asset('assets/img/home-slider/tractor-slider-4.jpg') }}) no-repeat;">
            </div>
        </div>
    </div>
    <div class="taxi_slider_text">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 d-flex">
                    <div class="left_text">
                        <h5 class="wow animated fadeInUp" data-wow-delay="0.2s">Rent all the</h5>
                        <h3 class="wow animated fadeInUp" data-wow-delay="0.4s">Farming Machine</h3>
                        <p class="wow animated fadeInUp" data-wow-delay="0.6s">The largest and best online
                            machinaryplatform.</p>
                        <a class="main_btn white wow animated fadeInLeft" data-wow-delay="0.8s" href="#">Get a
                            Product</a>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>
</section>







<section class="bike_type_area tractor_green_bus p_100">
    <div class="container">
        <div class="leaf_title text-center wow animated fadeInUp" data-wow-delay="0.2s">
            <h2>Sell Products</h2>
        </div>
        <div class="g_fillter">

        </div>
        <div class="row bike_type_inner bus_inner">
            @forelse($products as $prod)
            <div class="col-lg-4 col-sm-6 bus axel lim wow animated fadeInUp" data-wow-delay="0.2s">
                <div class="bus_item green">
                    <div class="bus_img"><a href="{{ route('single_product', $prod->id) }}"><img class="img-fluid"
                                src="{{ asset('storage/app/listing/product_images/3ced1d86e6a34e74cd5930fcb8896213e83abd30.png') }}" alt></a></div>
                    <div class="bus_body">
                        <h3>${{ $prod->product_price }}</h3>
                        <a href="{{ route('single_product', $prod->id) }}">
                            <h4>{{ $prod->product_title }}</h4>
                        </a>
                    </div>

                </div>
            </div>
            @empty
                NO PRODUCT FOUND
            @endforelse
        </div>
        <!-- <div class="all_load wow animated fadeInUp" data-wow-delay="0.4s">
            <a class="main_btn green" href="#">View More</a>
        </div> -->
    </div>
</section>

<div class="cart_sidebar green">
    <div class="cart_sidebar_inner">
        <div class="sidebar_top">
            <div class="top_bar d-flex justify-content-between">
                <h3>Shopping Cart</h3>
                <div class="cart_close_btn">
                    <p>Close <i class="ti-minus"></i></p>
                </div>
            </div>
            <div class="cart_side_list">
                <div class="media">
                    <div class="d-flex"><img src="img/product/cart-details/cart-1.jpg" alt></div>
                    <div class="media-body">
                        <h4>Smart light wood edition</h4>
                        <p>1 x <span>$40.00</span></p>
                        <i class="ti-close"></i>
                    </div>
                </div>
                <div class="media">
                    <div class="d-flex"><img src="img/product/cart-details/cart-1.jpg" alt></div>
                    <div class="media-body">
                        <h4>Smart light wood edition</h4>
                        <p>1 x <span>$40.00</span></p>
                        <i class="ti-close"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar_bottom">
            <h5>Sub Total</h5>
            <h6>$200.00</h6>
            <a class="main_btn green border" href="#">View Cart</a>
            <a class="main_btn green" href="#">Checkout</a>
        </div>
    </div>
</div>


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


@endsection
