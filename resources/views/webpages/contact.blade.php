@extends('layouts.app')

@section('content')
<div style="height: 0px"></div>
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<section class="breadcrumb_area" style="background: url({{ asset('assets/img/breadcrumb/contact.jpg') }})">
    <div class="container">
    <div class="breadcrumb_inner">
    <h3>Contact us</h3>
    <div class="link">
    <a href="index.html">Home</a>
    <a href="#">Contact</a>
    </div>
    </div>
    </div>
    </section>


    <section class="contact_information p_100">
    <div class="container">
    <div class="flag_center_title wow animated fadeInUp" data-wow-delay="0.2s">
    <h2><img src="img/icon/planting.png" alt> Contact Information</h2>
    </div>
    <div class="row contact_info_inner justify-content-center">
    <div class="col-lg-4 col-sm-6 wow animated fadeIn" data-wow-delay="0.2s">
    <div class="contact_info_item">
    <i class="icon-map_marker"></i>
    <h4>Location</h4>
    <p>Sahiwal Punjab Pakistan<br/> 57000, Pakistan</p>
    </div>
    </div>
    <div class="col-lg-4 col-sm-6 wow animated fadeIn" data-wow-delay="0.4s">
    <div class="contact_info_item">
    <i class="icon-phone1"></i>
    <h4>Contact Number</h4>
    <h5><a href="tel:+8801676790690">+92 324-676-1804</a> <span>(Personal)</span></h5>
    <h5><a href="tel:+8801676790690">+92 040-430-5005</a> <span>(Office)</span></h5>
    </div>
    </div>
    <div class="col-lg-4 col-sm-6 wow animated fadeIn" data-wow-delay="0.6s">
    <div class="contact_info_item">
    <i class="icon-envelop"></i>
    <h4>Mail Addres</h4>
    <h5><a href="https://droitthemes.com/cdn-cgi/l/email-protection#fb9894958f9a988fd59f9e9a979e89bb9e839a968b979ed5989496"><span class="__cf_email__" data-cfemail="d6b5b9b8a2b7b5a2f8b2b3b7bab3a496b3aeb7bba6bab3f8b5b9bb">cybrilforge.info@gmail.com</span></a></h5>
    <h5><a href="https://droitthemes.com/cdn-cgi/l/email-protection#215244535748424442444f55445361454e4c40484f0f424e4c"><span class="__cf_email__" data-cfemail="d9aabcabafb0babcbabcb7adbcab99bdb6b4b8b0b7f7bab6b4">Info@cuisahiwal.edu.pk</span></a></h5>
    </div>
    </div>
    </div>
    </div>
    </section>


    <!-- <section class="map_area">
    <div id="mapBox" class="mapBox row m0" data-lat="40.701083" data-lon="-74.1522848" data-zoom="12" data-marker="img/icon/marker.png" data-info="54B, Tailstoi Town 5238 La city, IA 522364" data-mlat="40.701083" data-mlon="-74.1522848">
    </div>
    </section> -->

    <section class="google-map">

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3433.0269445997014!2d73.11937827433167!3d30.63319819043844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3922b7843521246d%3A0xce853ce70cdffb79!2sCybrilforge%20Internationals!5e0!3m2!1sen!2s!4v1683838810178!5m2!1sen!2s"  class="google-map__one" allowfullscreen></iframe>

    </section>


<script>
    $(document).ready(function(){
        $('.preloader').hide(5000);
    })
</script>
@endsection
