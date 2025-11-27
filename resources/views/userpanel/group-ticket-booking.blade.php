<!DOCTYPE html>
<html lang="en">


    @include('userpanel.head')

    <body>
        <div class="page-wrapper bg_surface_color">
        
            @include('home.header')
            
            <div class="app-wrap">
                <div class="tf-container">
                    <div class="tf-statusbar d-flex justify-content-center align-items-center">
                        <a href="#" class="back-btn"> <i class="icon-left"></i> </a>
                        <h3>Booking</h3>
                    </div>
                </div>
            </div>
            
            @php
                if($flight_booking->booking_status == "Pending"){
                    $bg_class = "bg-warning";
                    $text_class = "text-warning";
                    $icon = "fa fa-clock";
                    $date_info = "Applied ".$flight_booking->created_at->diffForHumans();
                }elseif($flight_booking->booking_status == "In Progress"){
                    $bg_class = "bg-primary";
                    $text_class = "text-primary";
                    $icon = "fa fa-spinner";
                    $date_info = "Applied ".$flight_booking->created_at->diffForHumans();
                }elseif($flight_booking->booking_status == "Approved"){
                    $bg_class = "bg-success";
                    $text_class = "text-success";
                    $icon = "fa fa-check";
                    $date_info = $flight_booking->approval ? "Booked ".$flight_booking->approval->created_at->diffForHumans() : '';
                }elseif($flight_booking->booking_status == "Failed"){
                    $bg_class = "bg-danger";
                    $text_class = "text-danger";
                    $icon = "fa fa-times";
                    $date_info = $flight_booking->rejection ? "Rejected ".$flight_booking->rejection->created_at->diffForHumans() : '';
                }
            @endphp
            <div id="app-wrap">
                <div class="bill-payment-content">
                    <div class="tf-container">
                        <div class="mt-3 bill-topbar">
                            <i class="fa fa-plane" ></i>
                            <h4 class="fw_6">Flight Booking</h4>
                        </div>
                        <div class="wrapper-bill">
                            <div class="archive-top ">
                                <div class="d-flex justify-content-center align-items-center">
                                    <span class="circle-box lg {{$bg_class}} fs-large d-flex justify-content-center align-items-center">
                                        <i class="{{$icon}} text-white" style="font-size: xx-large;"></i>
                                    </span>
                                </div>
                                <h1><a href="#" class="{{$text_class}}">{{ $flight_booking->booking_status }}</a></h1>
                                <p class="fw_4 mt-2">{{$date_info}}</p>
                                <div class="row justify-content-center">
                                    @if($flight_booking->booking_status == "Approved")
                                        @if($flight_booking->approval )
                                            @if($flight_booking->approval->document)
                                                <a href="{{ route('download.user_flight_gt',$flight_booking->id) }}" class="tf-btn accent w-auto small mb-3"><i class="fa fa-download" ></i> Download Ticket</a>
                                            @endif
                                            <p>{{$flight_booking->approval->note}}</p>
                                        @endif
                                    @elseif($flight_booking->booking_status == "Failed")
                                        @if($flight_booking->rejection )
                                            @if($flight_booking->rejection->document)
                                                <a href="{{ route('download.user_gt_rejection',$flight_booking->id) }}" class="tf-btn accent w-auto small mb-3"><i class="fa fa-download" ></i> Download Document</a>
                                            @endif
                                            <p>{{$flight_booking->rejection->note}}</p>
                                            <p>{{$flight_booking->rejection->refund_note}}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="dashed-line"></div>
                            <div class="archive-bottom">
                                <h2 class="text-center">Application Information</h2>
                                <ul>
                                    <li class="list-info-bill">Booking Id <span>{{ $flight_booking->booking_id}}</span> </li>
                                    <li class="list-info-bill">Contact No. <span>{{ $flight_booking->contact_no }} </span> </li>
                                    <li class="list-info-bill">Email <span>{{ $flight_booking->email_id }} </span> </li>
                                </ul>
                                <div class="wrap-sl-country m-3">
                                    <span class="box-sl-profile style1 btn-flight_info-up text-dark" >
                                        <i class="fa fa-plane" ></i> Flight Info
                                    </span>
                                    <span class="box-sl-profile style1 btn-passenger_info-up text-dark">
                                        <i class="fa fa-user"></i> Passangers
                                    </span>
                                    <span class="box-sl-profile style1 btn-payment_info-up text-dark" >
                                        <i class="fa fa-wallet" ></i> Payment Info
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tf-panel flight_info up">
            <div class="panel_overlay"></div>
            <div class="panel-box panel-up panel-st-app">
                <div class="d-flex justify-content-center">
                    <span class="line"></span>
                </div>
                <h3 class="panel-title fw_6 text-center">Flight Info</h3>
                <ul class="panel-content mt-3">
                    <li class="item ">
                        <a>From <span>{{ $flight_booking->flight['from'] }} {{ $flight_booking->flight['dep'] }}</span></a>
                    </li>
                    <li class="item ">
                        <a>To <span>{{ $flight_booking->flight['to'] }} {{ $flight_booking->flight['arv'] }}</span></a>
                    </li>
                    <li class="item ">
                        <a>Airline <span>{{ $flight_booking->flight['airline'] }} {{ $flight_booking->flight['flight_no'] }}</span></a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tf-panel passenger_info up">
            <div class="panel_overlay"></div>
            <div class="panel-box panel-up panel-st-app">
                <div class="d-flex justify-content-center">
                    <span class="line"></span>
                </div>
                <h3 class="panel-title fw_6 text-center">Passengers Info</h3>
                <ul class="panel-content mt-3">
                    @foreach($flight_booking->passangers as $passenger)
                        <li class="item ">
                            <a>{{ $passenger->f_name}} {{ $passenger->l_name}} ({{ $passenger->pax_type}}) <span>{{ $passenger->passport_no }}</span></a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="tf-panel payment_info up">
            <div class="panel_overlay"></div>
            <div class="panel-box panel-up panel-st-app">
                <div class="d-flex justify-content-center">
                    <span class="line"></span>
                </div>
                <h3 class="panel-title fw_6 text-center">Payment Info</h3>
                
                <ul class="panel-content mt-3">
                    <li class="item ">
                        <a>Amount <span>{{ $flight_booking->amount }} BHD</span></a>
                    </li>
                    <li class="item ">
                        <a>Payment Method <span>{{ $flight_booking->payment_method }}</span></a>
                    </li>
                    <li class="item ">
                        <a>Payment Reference ID <span>{{ $flight_booking->payment_reference }}</span></a>
                    </li>
                    <li>
                        <h4 class="secondary_color fw_4 d-flex justify-content-between align-items-center"> &nbsp; 
                            @if($flight_booking->payment_status == "Pending")
                                <a class="text-warning fw_7">Verifying...</a>
                            @elseif($flight_booking->payment_status == "Paid")
                                <a class="success_color fw_7">Paid</a>
                            @elseif($flight_booking->payment_status == "Failed")
                                <a class="text-danger fw_7">Failed</a>
                            @endif
                        </h4>
                    </li>
                </ul>
            </div>
        </div>

        @include('userpanel.scripts')
        <script>
            var flightInfo = $(".flight_info");
            const openFlightInfo = function () {
                flightInfo.addClass("panel-open");
            };

            $(".btn-flight_info-up").on("click", function () {
                openFlightInfo();
            });

            var passengerInfo = $(".passenger_info");
            const openPassengerInfo = function () {
                passengerInfo.addClass("panel-open");
            };

            $(".btn-passenger_info-up").on("click", function () {
                openPassengerInfo();
            });

            var paymentInfo = $(".payment_info");
            const openPaymentInfo = function () {
                paymentInfo.addClass("panel-open");
            };

            $(".btn-payment_info-up").on("click", function () {
                openPaymentInfo();
            });
        </script>

    </body>
</html>