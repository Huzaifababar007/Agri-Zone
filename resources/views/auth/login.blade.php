<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="img/favicon-red.png" type="image/png">
    <title>Motodeal</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/icomoon-icon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/themify-icon/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/linericon/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/vendors/datetimepicker/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/nice-select/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/owl-carousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/slick/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/jquery-ui/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/nice-scroll/jquery.mCustomScrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/popup/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/animate-css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset ('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset ('assets/css/responsive.css') }}">

</head>

<body data-scroll-animation="true">
    <div class="preloader">
        <div class="main-loader">
            <span class="loader1"></span>
            <span class="loader2"></span>
            <span class="loader3"></span>
        </div>
    </div>


    <section class="breadcrumb_area" style="background: url({{ asset('assets/img/breadcrumb/signin.jpg') }})">
        <div class="container">
            <div class="breadcrumb_inner">
                <h3>Account Login</h3>
                <div class="link">
                    <a href="index.html">Home</a>
                    <a href="#">Login</a>
                </div>
            </div>
        </div>
    </section>


    <section class="create_account_area p_100">
        <div class="container">
            <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
                <h2><img src="{{ asset('assets/img/icon/sprout.png') }}" alt>Account Login</h2>
            </div>
            <div class="create_account_box">
                <h6>Login with social network</h6>
                <div class="social_singup">
                    <a href="#"><i class="fa fa-google-plus"></i></a>
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                </div>
                <div class="or">
                    <p>or</p>
                </div>
                <form class="row contact_form" method="POST" action="{{ route('login') }}"
                    aria-label="{{ __('Login') }}">
                    @csrf
                    <div class="form-group col-md-12">
                        <input id="email" type="email" placeholder="Enter Email"
                            class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                            value="{{ old('email') }}" required autofocus>

                        @if ($errors->has('email'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                        @endif
                    </div>
                    <div class="form-group col-md-12">
                        <input id="password" type="password" placeholder="Enter Password"
                            class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password"
                            required>

                        @if ($errors->has('password'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                        @endif

                        <a class="forgot" href="{{route('password.request')}}">Forgot Password?</a>
                    </div>
                    <div class="form-group col-md-12">
                        <button type="submit" value="submit" class="btn submit_btn red form-control">Sign in</button>
                        <h5>Don’t have an account? <a href="{{ route('register') }}">Create Here</a></h5>
                    </div>
                </form>
            </div>
        </div>
    </section>





    <script src="{{ asset('assets/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

    <script src="{{ asset('assets/vendors/datetimepicker/moment.js') }}"></script>
    <script src="{{ asset('assets/vendors/datetimepicker/tempusdominus-bootstrap-4.min.js') }}">
    </script>
    <script src="{{ asset('assets/vendors/nice-select/js/jquery.nice-select.min.js') }}">
    </script>
    <script src="{{ asset('assets/vendors/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/isotope/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/slick/slick.js') }}"></script>
    <script src="{{ asset('assets/vendors/counter-up/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/counter-up/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/nice-scroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/vendors/nice-scroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/nice-scroll/jquery.mCustomScrollbar.concat.min.js') }}">
    </script>
    <script src="{{ asset('assets/vendors/popup/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/animate-css/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme-dist.js') }}"></script>


    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/v52afc6f149f6479b8c77fa569edb01181681764108816"
        integrity="sha512-jGCTpDpBAYDGNYR5ztKt4BQPGef1P0giN6ZGVUi835kFF88FOmmn8jBQWNgrNd8g/Yu421NdgWhwQoaOPFflDw=="
        data-cf-beacon='{"rayId":"7cb73f93bc34d059","version":"2023.4.0","r":1,"b":1,"token":"327f02abe4ab496bb762653489d2ae1d","si":100}'
        crossorigin="anonymous"></script>

</body>

</html>
