@extends('layouts.app')

@section('content')
<div style="height: 0px"></div>
<section class="breadcrumb_area" style=" background-position: inherit; background: url(https://media.istockphoto.com/id/510948629/photo/american-dollars-grow-from-the-ground.jpg?s=612x612&w=0&k=20&c=u9Hmk5QDZEMMUjs-n2FNmNEq5XfyASe30tqPpykp4Uk=)">
    <div class="container">
    <div class="breadcrumb_inner">
    <h3>About us</h3>
    <div class="link">
    <a href="#">Home</a>
    <a href="#">About</a>
    </div>
    </div>
    </div>
    </section>
    <section class="auto_market_area p_100">
        <div class="container">
        <div class="row market_inner">
        <div class="col-lg-6">
        <div class="market_text">
        <h3><img src="img/icon/flag-2.png" alt>World largest <span>Agriculture</span> marketplace.</h3>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Our Mission</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Our Mission</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Our Goal</a>
        </li>
        </ul>
        <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation.</p>

        </div>
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation.</p>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation.</p>
        </div>
        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation.</p>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation.</p>
        </div>
        </div>
        </div>
        </div>
        <div class="col-lg-6">
        <div class="market_image">
        <!-- <img class="img-fluid" src="img/market-car-1.png" alt> -->
        <img class="img-fluid" src="https://media.istockphoto.com/id/1047648916/photo/eco-friendly-business-green-profit-growing-money-and-sustainable-economy-concept-3d-rendering.jpg?s=612x612&w=0&k=20&c=r5RVQnG3m7KDG15-EYYqGLpk0nA5MF4n6nhntajGlp4=" alt>
        </div>
        </div>
        </div>
        </div>
        </section>
        <section class="car_about_area yacht_dubble_img about_counter">
            <div class="container">
            <p class="single_text">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do them minim veniam, quis nostrud exercitation. ullamco laboris nisi ut aliquip ex ea commodo consequat duis aute</p>
            <div class="row counter_inner">
            <div class="col-lg-3 col-sm-6 wow animated fadeInUp" data-wow-delay="0.2s">
            <div class="counter_item">
            <h4><span class="counter">2,505</span>+</h4>
            <h6>Yacht For Sale</h6>
            </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow animated fadeInUp" data-wow-delay="0.4s">
            <div class="counter_item">
            <h4><span class="counter">500</span>+</h4>
            <h6>Global Customers</h6>
            </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow animated fadeInUp" data-wow-delay="0.6s">
            <div class="counter_item">
            <h4><span class="counter">30</span>+</h4>
            <h6>Countries</h6>
            </div>
            </div>
            <div class="col-lg-3 col-sm-6 wow animated fadeInUp" data-wow-delay="0.8s">
            <div class="counter_item">
            <h4><span class="counter">203</span>+</h4>
            <h6>Empolyees</h6>
            </div>
            </div>
            </div>
            <div class="counter_person">
            <img class="img-fluid" src="img/counter-person.jpg" alt>
            </div>
            </div>
            </section>
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<section class="general_ques_area p_100">
    <div class="container">
        <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
            <h2><img src="{{ asset('assets/img/icon/planting.png') }}" alt> General Questions</h2>
        </div>
        <div class="general_ques_inner">
            <div class="accordion" id="accordionExample">
                <div class="card">
                    <div class="card-header" id="headingOne">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne"
                            aria-expanded="true" aria-controls="collapseOne">
                            How do I sell my products on Agrizone?
                            <i class="ti-plus"></i>
                            <i class="ti-minus"></i>
                        </button>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            To sell your products, create a seller account, list your items with detailed descriptions
                            and pricing, and upload high-quality product images. Once approved, your products will be
                            visible to potential buyers, and you can manage your sales through your account dashboard.
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingTwo">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            How do I contact customer support?
                            <i class="ti-plus"></i>
                            <i class="ti-minus"></i>
                        </button>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                        <div class="card-body">
                            If you need assistance, you can reach our customer support team through the "Contact Us"
                            page on our website. Fill out the form with your inquiry, and we'll get back to you
                            promptly.
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingThree">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Are the products on Agrizone organic?
                            <i class="ti-plus"></i>
                            <i class="ti-minus"></i>
                        </button>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            While we offer a wide range of products, including organic options, not all products are
                            organic. You can find organic products by using the provided filters or referring to the
                            product descriptions for specific certifications.
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingfour">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                            Are the products on Agrizone certified and reliable?
                            <i class="ti-plus"></i>
                            <i class="ti-minus"></i>
                        </button>
                    </div>
                    <div id="collapsefour" class="collapse" aria-labelledby="headingfour"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            Its just a platform where you can sell and buy all the agriculture things which you want.
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingfive">
                        <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                            data-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                            Is Agrizone available in multiple languages?
                            <i class="ti-plus"></i>
                            <i class="ti-minus"></i>
                        </button>
                    </div>
                    <div id="collapsefive" class="collapse" aria-labelledby="headingfive"
                        data-parent="#accordionExample">
                        <div class="card-body">
                            Currently, Agrizone is available in [specify languages], providing a multilingual experience
                            for users. You can select your preferred language from the language settings available on
                            the website to navigate and interact with the platform in your desired language.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="qustion_form_area pad_btm">
    <div class="container">
        <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
            <h2><img src="img/icon/sprout.png" alt> Ask a Question</h2>
        </div>
        <div class="question_form_inner">
            <form class="row contact_form" action="https://droitthemes.com/html/motodeal/contact_process.php"
                method="post" id="contactForm" novalidate="novalidate">
                <div class="form-group col-md-6">
                    <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                </div>
                <div class="form-group col-md-6">
                    <input type="text" class="form-control" id="number" name="number" placeholder="Phone">
                </div>
                <div class="form-group col-md-6">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                </div>
                <div class="form-group col-md-6">
                    <select class="nice_select">
                        <option value="1">Select Service</option>
                        <option value="2">Select Service</option>
                        <option value="4">Select Service</option>
                    </select>
                </div>
                <div class="form-group col-md-12">
                    <textarea class="form-control" name="message" id="message" rows="1"
                        placeholder="Message"></textarea>
                </div>
                <div class="form-group col-md-12">
                    <button type="submit" value="submit" class="btn submit_btn red form-control">Ask now</button>
                </div>
            </form>
        </div>
    </div>
</section>

<div class="container">
    <div class="solid_br"></div>
</div>

<section class="faq_counter_area pad_btm">
    <div class="container">
        <p class="single_text_faq pad_top">Find answers to commonly asked questions about Agrizone's services, products,
            and platform. Our comprehensive FAQ page provides valuable information to help you make the most of your
            agricultural experience with ease and confidence.</p>
        <div class="row counter_inner">
            <div class="col-lg-3 wow animated fadeInUp" data-wow-delay="0.2s">
                <div class="counter_item red">
                    <h4><span class="counter">2,505</span>+</h4>
                    <h6>Yacht For Sale</h6>
                </div>
            </div>
            <div class="col-lg-3 wow animated fadeInUp" data-wow-delay="0.4s">
                <div class="counter_item red">
                    <h4><span class="counter">500</span>+</h4>
                    <h6>Global Customers</h6>
                </div>
            </div>
            <div class="col-lg-3 wow animated fadeInUp" data-wow-delay="0.6s">
                <div class="counter_item red">
                    <h4><span class="counter">30</span>+</h4>
                    <h6>Service Centers</h6>
                </div>
            </div>
            <div class="col-lg-3 wow animated fadeInUp" data-wow-delay="0.8s">
                <div class="counter_item red">
                    <h4><span class="counter">203</span>+</h4>
                    <h6>Empolyees</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function(){
        $('.preloader').hide(5000);
    })
</script>
@endsection
