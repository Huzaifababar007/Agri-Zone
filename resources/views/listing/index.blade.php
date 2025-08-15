@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <div class="container-fluid">
        <section class="selling">
            <div class="row dashboard-area">
				<div class="col-md-2">
						<div class="navigation-side">
							<ul class="dashboard-menu">
								<li class="m-item" style="background: #006014;">User Dashboard</li>
								<a href="{{ route('home') }}">
									<li class="m-item">Dashboard</li>
								</a>
								<a href="{{ route('listing.index') }}">
									<li class="m-item">Add New Listing</li>
								</a>
								<a href="{{ route('user_listing') }}">
									<li class="m-item">View All Listings</li>
								</a>
								<a href="#">
									<li class="m-item">Profile Managment</li>
								</a>
								<a href="#">
									<li class="m-item">Chatbox</li>
								</a>
							</ul>
							<div class="logoutButton">
								Logout
							</div>
						</div>
				</div>
				<div class="col-md-10">
                    <div class="content-area">
                        <h1>  ADD NEW PRODUCT </h1>
                    </div>
                    <div class="section-content">
                        <form action="{{ route('addProd') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label for=""> Product Title</label>
                            <input type="text" name="title" placeholder="Product Title" class="form-control">
                            <label for=""> Product Description</label>
                            <textarea class="form-control" rows="4" id="description" name="discription" placeholder="Product Description"></textarea>
                            <label for="">Product Type</label>
                            <select name="product_type" class="form-control">
                                <option disabled>Sell/Rent</option>
                                <option value="sell">Sell</option>
                                <option value="rent">Rent</option>
                            </select>

                            <label for=""> Uplaod Media</label>
                            <div class="abc">
                            <input type="file" name="file" class="form-control file_edit"  >
                            </div>
                            <label for=""> Product Cost</label>
                            <input type="number" value="cost" name="product_price" class="form-control" placeholder="1000 USD" >

                           <center> <button class="btn btn-primary mt-2" type="submit" style="width: 100%; margin-top: 20px;">Add Listing</button></center>
                    </div>
				</div>
			</div>
        </section>


        <style>
			.row.dashboard-area {
				height: 100vh;
				background: #fbfbfb;
				margin-top: 215px;
			}
			.navigation-side {
				height: 100vh;
				background: #0cc533;
			}
			.col, .col-1, .col-10, .col-11, .col-12, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-auto, .col-lg, .col-lg-1, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-auto, .col-md, .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-auto, .col-sm, .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-auto, .col-xl, .col-xl-1, .col-xl-10, .col-xl-11, .col-xl-12, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-5, .col-xl-6, .col-xl-7, .col-xl-8, .col-xl-9, .col-xl-auto{
				padding-left: 0px;
				padding-right: 0px;
			}
			.logoutButton{
				padding-left: 25px;
				height: 60px;
				width: 100%;
				background: #006014;
				line-height: 60px;
				color: white;
				font-size: 17px;
				font-family: 'Kanit', sans-serif;
				position: absolute;
				bottom: 0px;
			}
			ul.dashboard-menu {
				padding-inline-start: 0px;
				list-style-type: none;
			}
			li.m-item {
				padding-left: 26px;
				height: 66px;
				line-height: 65px;
				color: white;
				font-size: 17px;
				font-family: 'Kanit', sans-serif;
			}
			li.m-item:hover{
				background: #09701f;
			}
            .section-content{
                width: 90%;
                margin: 0 auto;
            }
            .form-control {
                border: 1px solid green;
                /* padding: 14px !important; */
                outline: none;
                border-radius: 0px;
            }
            .form-control:focus{
                box-shadow: none !important;
            }
            h1 {
                text-align: center;
                margin-top: 28px;
                margin-bottom: 28px;
                font-size: 27px;
                color: #0cc533;
            }
        </style>
    </div>
@endsection
