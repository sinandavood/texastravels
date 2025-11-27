<!DOCTYPE html>
<html lang="en">


    @include('userpanel.head')

    <body>
        <div class="page-wrapper min-vh-100">
        
            @include('home.header')
            
            <div class="app-wrap">
                <div class="tf-container">
                    <div class="tf-statusbar d-flex justify-content-center align-items-center">
                        <a href="#" class="back-btn"> <i class="icon-left"></i> </a>
                        <h3>Booking History</h3>
                    </div>
                </div>
            </div>
            

            <div class="app-section st1 wrap-filter-rs bg_white_color mt-1">
                <div class="tf-container">
                    <div class="filter-rs">
                        <div class="input-field">
                            <span class="icon-search"></span>
                            <input required class="search-field value_input" placeholder="Search" type="text">
                            <span class="icon-clear"></span>
                        </div>
                        <a href="#" id="btn-popup-up"><i class="icon-filter"></i> </a>
                    </div>
                </div>
            </div>
                
            <div class="app-section st1 mt-1 bg_white_color">
                <div class="tf-container">
                    <div class="trading-month">
                        <h4 class="fw_5 mb-3">By latest</h4>
                        <div class="group-trading-history mb-5">
                            @foreach($all_bookings as $booking)
                            @php
                                if($booking->type == "visa"){
                                    $booking_type = "Visa Application";
                                    $icon = "fa-file-signature";
                                    $link = "my-visa-application/".$booking->id;
                                }
                                elseif($booking->type == "flight_sp"){
                                    $booking_type = "Flight Booking";
                                    $icon = "fa-plane";
                                    $link = "my-group-flight-booking/".$booking->id;
                                }
                                elseif($booking->type == "hotel"){
                                    $booking_type = "Hotel Booking";
                                    $icon = "fa-hotel";
                                    $link = "my-hotel-booking/".$booking->id;
                                }
                                elseif($booking->type == "tour"){
                                    $booking_type = "Tour Booking";
                                    $icon = "fa-map-marked-alt";
                                    $link = "my-tour-booking/".$booking->id;
                                }
                                switch($booking->booking_status){
                                    case "Pending" : $stroke = "text-warning";
                                    break;
                                    case "Approved" : $stroke = "text-success";
                                    break;
                                    case "Failed" : $stroke = "text-danger";
                                    break;
                                    default : $stroke = "text-primary";
                                }
                            @endphp
                            <a class="tf-trading-history" href="{{ url($link) }}">
                                <div class="inner-left">
                                    <div class="thumb">
                                        <div class="icon-box ">
                                            <i class="fa {{$icon}}" aria-hidden="true" style="color: #1e3edb;"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="content">
                                        <h4>{{ $booking_type }}</h4>
                                        <p>{{ $booking->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="num-val {{ $stroke }} text-capitalize">{{ $booking->booking_status }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                    
            </div>
                
            <div class="tf-panel up">
                <div class="panel-box panel-up panel-filter-history">
                    <div class="header mb-1 is-fixed">
                        <div class="tf-container">
                            <div class="tf-statusbar d-flex justify-content-center align-items-center">
                                <a href="#" class="clear-panel"> <i class="icon-left"></i> </a>
                                <h3>Filter</h3>
                            </div>
                        </div>
                    </div>
                    <div id="app-wrap" class="style1">
                        <div class="mt-6">
                            <div class="tf-container">
                                <h4 class="mt-3 mb-3">Monthly</h4>
                                <ul class="filter-history">
                                    <li><a href="#"class="tf-btn large active">All</a></li>
                                    <li><a href="#"class="tf-btn large">Jan</a></li>
                                    <li><a href="#"class="tf-btn large">Feb</a></li>
                                    <li><a href="#"class="tf-btn large">Mar</a></li>
                                    <li><a href="#"class="tf-btn large">Apr</a></li>
                                    <li><a href="#"class="tf-btn large">May</a></li>
                                    <li><a href="#"class="tf-btn large">Jun</a></li>
                                    <li><a href="#"class="tf-btn large">July</a></li>
                                    <li><a href="#"class="tf-btn large">Aug</a></li>
                                    <li><a href="#"class="tf-btn large">Sep</a></li>
                                    <li><a href="#"class="tf-btn large">Oct</a></li>
                                    <li><a href="#"class="tf-btn large">Nov</a></li>
                                    <li><a href="#"class="tf-btn large">Dec</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-1">
                            <div class="container">
                                <h4 class="mt-3 mb-3">Status</h4>
                                <ul class="filter-history status">
                                    <li><a href="#"class="tf-btn large active">All</a></li>
                                    <li><a href="#"class="tf-btn large">Successful</a></li>
                                    <li><a href="#"class="tf-btn large">Processing</a></li>
                                    <li><a href="#"class="tf-btn large">Failure</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-btn">
                            <div class="tf-container">
                                <a href="61_filter-research.html" class="tf-btn accent large">Apply</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @include('userpanel.scripts')

    </body>
</html>