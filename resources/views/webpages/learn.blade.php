@extends('layouts.app')

@section('content')
<div style="height: 0px"></div>
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

    <iframe src="https://www.agriculture.com/news" />

<script>
    $(document).ready(function(){
        $('.preloader').hide(5000);
    })
</script>
@endsection
