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
                if($visa_application->application_status == "Pending"){
                    $bg_class = "bg-warning";
                    $text_class = "text-warning";
                    $icon = "fa fa-clock";
                    $date_info = "Applied ".$visa_application->created_at->diffForHumans();
                }elseif($visa_application->application_status == "In Progress"){
                    $bg_class = "bg-primary";
                    $text_class = "text-primary";
                    $icon = "fa fa-spinner";
                    $date_info = "Applied ".$visa_application->created_at->diffForHumans();
                }elseif($visa_application->application_status == "Approved"){
                    $bg_class = "bg-success";
                    $text_class = "text-success";
                    $icon = "fa fa-check";
                    $date_info = $visa_application->approval ? "Approved ".$visa_application->approval->created_at->diffForHumans() : '';
                }elseif($visa_application->application_status == "Failed"){
                    $bg_class = "bg-danger";
                    $text_class = "text-danger";
                    $icon = "fa fa-times";
                    $date_info = $visa_application->rejection ? "Rejected ".$visa_application->rejection->created_at->diffForHumans() : '';
                }
            @endphp
            <div id="app-wrap">
                <div class="bill-payment-content">
                    <div class="tf-container">
                        <div class="mt-3 bill-topbar">
                            <i class="fa fa-file-signature" ></i>
                            <h4 class="fw_6">Visa Application</h4>
                        </div>
                        <div class="wrapper-bill">
                            <div class="archive-top ">
                                <div class="d-flex justify-content-center align-items-center">
                                    <span class="circle-box lg {{$bg_class}} fs-large d-flex justify-content-center align-items-center">
                                        <i class="{{$icon}} text-white" style="font-size: xx-large;"></i>
                                    </span>
                                </div>
                                <h1><a href="#" class="{{$text_class}}">{{ $visa_application->application_status }}</a></h1>
                                <h3 class="mt-2 fw_6">{{$visa_application->visaPack->visaCountry->country}} </h3>
                                <h3 class="mt-2 fw_6">{{$visa_application->visaPack->visaType->title}} - {{ $visa_application->visaPack->title }}</h3>
                                <p class="fw_4 mt-2">{{$date_info}}</p>
                                <div class="row justify-content-center">
                                    @if($visa_application->application_status == "Approved")
                                        @if($visa_application->approval )
                                            @if($visa_application->approval->document)
                                                <a href="{{ route('download.user_visa',$visa_application->id) }}" class="tf-btn accent w-auto small mb-3"><i class="fa fa-download" ></i> Download Visa</a>
                                            @endif
                                            <p>{{$visa_application->approval->note}}</p>
                                        @endif
                                    @elseif($visa_application->application_status == "Failed")
                                        @if($visa_application->rejection )
                                            @if($visa_application->rejection->document)
                                                <a href="{{ route('download.user_visa_rejection',$visa_application->id) }}" class="tf-btn accent w-auto small mb-3"><i class="fa fa-download" ></i> Download Document</a>
                                            @endif
                                            <p>{{$visa_application->rejection->note}}</p>
                                            <p>{{$visa_application->rejection->refund_note}}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="dashed-line"></div>
                            <div class="archive-bottom">
                                <h2 class="text-center">Application Information</h2>
                                <ul>
                                    <li class="list-info-bill">Application Id <span>{{ $visa_application->application_id}}</span> </li>
                                    <li class="list-info-bill">Name <span>{{ $visa_application->f_name}} {{ $visa_application->l_name}}</span> </li>
                                    <li class="list-info-bill">Passport No. <span>{{ $visa_application->passport_no}} </span> </li>
                                    <li class="list-info-bill">DOB <span>{{ Carbon\Carbon::parse($visa_application->dob)->format('d M Y') }} </span> </li>
                                    <li class="list-info-bill">Nationality <span>{{ $visa_application->nationality }} </span> </li>
                                    <li class="list-info-bill">Contact No. <span>{{ $visa_application->contact_no }} </span> </li>
                                    <li class="list-info-bill">Email <span>{{ $visa_application->email_id }} </span> </li>
                                </ul>

                                <div class="wrap-sl-country m-3">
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

        <div class="tf-panel payment_info up">
            <div class="panel_overlay"></div>
            <div class="panel-box panel-up panel-st-app">
                <div class="d-flex justify-content-center">
                    <span class="line"></span>
                </div>
                <h3 class="panel-title fw_6 text-center">Payment Info</h3>
                
                <ul class="panel-content mt-3">
                    <li class="item ">
                        <a>Amount <span>{{ $visa_application->amount }} BHD</span></a>
                    </li>
                    <li class="item ">
                        <a>Payment Method <span>{{ $visa_application->payment_method }}</span></a>
                    </li>
                    <li class="item ">
                        <a>Payment Reference ID <span>{{ $visa_application->payment_reference }}</span></a>
                    </li>
                    <li>
                        <h4 class="secondary_color fw_4 d-flex justify-content-between align-items-center"> &nbsp; 
                            @if($visa_application->payment_status == "Pending")
                                <a class="text-warning fw_7">Verifying...</a>
                            @elseif($visa_application->payment_status == "Paid")
                                <a class="success_color fw_7">Paid</a>
                            @elseif($visa_application->payment_status == "Failed")
                                <a class="text-danger fw_7">Failed</a>
                            @endif
                        </h4>
                    </li>
                </ul>
            </div>
        </div>

        @include('userpanel.scripts')
        <script>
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