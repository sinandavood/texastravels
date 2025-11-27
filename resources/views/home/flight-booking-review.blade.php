<!DOCTYPE html>
<html lang="zxx">
    
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            <!-- Page Banner Start -->
            <section class="page-banner-two rel z-1">
                <div class="container-fluid">
                    <hr class="mt-0">
                    <div class="container">
                        <div class="banner-inner pt-15 pb-25">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Flight Booking Review</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Page Banner End -->
            
            @if(session('contact_success_msg'))
                <div class="container" id="SuccessAlert">
                    <div class="row align-items-center justify-content-end p-3 w-100" style="position:fixed;z-index:999;bottom:3%;">
                        <div class="col-md-5 col-12 aos-init aos-animate" >
                            <div class="success_msg_pop bg-success" style="border-radius: 6px;padding: 8px;color: #edffe9;" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <b><i class="fa fa-check me-2" aria-hidden="true"></i> {{session('contact_success_msg')}}</b>
                                    <i class="fa fa-times" aria-hidden="true" role="button" onclick="hideAlert()"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            
            <!-- Tour Details Area start -->
            <section class="tour-details-page pb-100">
                <div class="container">
                    <div class="row" >
                        <div class="col-lg-7 col-md-7">
                            <div class="tour-details-content">
                                <section class="popular-destinations-area rel z-1">
                                    <div class="container p-0">
                                        <div class="row justify-content-center pt-2" style="border: 1px solid var(--border-color);">
                                            <div class="col-md-12">
                                                <div class="destination-item style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                                    <div class="d-flex align-items-center justify-conent-center  p-3 flight-headpart" >
                                                        <div class="feature-authors">
                                                            <img src="public/storage/{{$groupTicket->airlines->image}}" class="me-0" style="object-fit:cover;" alt="Flights">
                                                        </div>
                                                        <div class="flights-row1">
                                                            <div class="d-block ps-3">
                                                                <b style="font-size:12px;">{{$groupTicket->airlines->airline}}</b>
                                                                <p class="mb-0" style="font-size:12px;">{{$groupTicket->flight_no}}</p>
                                                            </div>
                                                            <div class="d-block ps-3">
                                                                <b style="font-size:12px;" class="text-danger"><i class="fas fa-exclamation-circle"></i> {{$groupTicket->refund_type}}</b>
                                                                <p class="mb-0" style="font-size:12px;">Available seats <b>{{$groupTicket->seats}}</b></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="content w-100 flight-content py-2 px-3">
                                                        <div class="destination-header justify-content-between align-items-center w-100">
                                                            <div class="text-center" style="max-width:40%;">
                                                                <span class="location m-0">{{ \Carbon\Carbon::parse($groupTicket->dep_date)->format('j M Y') }}</span>
                                                                <b class="location text-center m-0">{{$groupTicket->dep_time}}</b>
                                                                <span class="location m-0">{{$groupTicket->from_airport}}</span>
                                                                <!--<i class="fas fa-plane-departure"></i> -->
                                                            </div>
                                                            <div class="text-center">
                                                                <b class="location text-center">To</b>
                                                            </div>
                                                            <div class="text-center" style="max-width:40%;">
                                                                <span class="location m-0">{{ \Carbon\Carbon::parse($groupTicket->arv_date)->format('j M Y') }}</span>
                                                                <b class="location text-center m-0">{{$groupTicket->arv_time}}</b>
                                                                <span class="location m-0">{{$groupTicket->to_airport}} </span>
                                                                <!--<i class="fas fa-plane-arrival"></i>-->
                                                            </div>
                                                        </div>
                
                                                        <ul class="blog-meta m-5 justify-content-between" style="font-size:14px; border-top:1px solid #e9e9e9;">
                                                            <li class="text-success"><i class="fas fa-flag"></i> {{$groupTicket->stops}}</li>
                                                            <li><i class="fas fa-suitcase-rolling"></i> {{$groupTicket->baggage}}</li>
                                                        </ul>
                                                        <div class="destination-footer mt-0">
                                                            <span>&nbsp;</span>
                                                            <span class="price"><span>{{$groupTicket->price}} BHD</span>&nbsp;</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="blog-sidebar tour-sidebar">
                                                    @for($i=0; $i< $adult_count; $i++)
                                                        <div class="row">
                                                            <div>
                                                                <b>Adult {{$i+1}}</b>
                                                                @if($flight_booking_data['adult_gender'][$i] == "male")
                                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['adult_f_name'][$i]}}/{{$flight_booking_data['adult_l_name'][$i]}}</span>
                                                                @else
                                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['adult_f_name'][$i]}}/{{$flight_booking_data['adult_l_name'][$i]}}</span>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="col-md-6 col-6">
                                                                <b>DOB: </b><p>{{$flight_booking_data['adult_dob'][$i]}}</p>
                                                            </div> 
                                                            <div class="col-md-6 col-6">
                                                                <b>Nationality: </b><p>{{$flight_booking_data['adult_nationality'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Passport No: </b><p>{{$flight_booking_data['adult_pp_no'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Date of expiry: </b><p>{{$flight_booking_data['adult_doe'][$i]}}</p>
                                                            </div>
                                                        </div>
                                                        <hr class="mb-25">
                                                    @endfor
                                                    
                                                    @for($i=0; $i< $child_count; $i++)
                                                        <div class="row">
                                                            <div>
                                                                <b>Child {{$i+1}}</b>
                                                                @if($flight_booking_data['child_gender'][$i] == "male")
                                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['child_f_name'][$i]}}/{{$flight_booking_data['child_l_name'][$i]}}</span>
                                                                @else
                                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['child_f_name'][$i]}}/{{$flight_booking_data['child_l_name'][$i]}}</span>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="col-md-6 col-6">
                                                                <b>DOB: </b><p>{{$flight_booking_data['child_dob'][$i]}}</p>
                                                            </div> 
                                                            <div class="col-md-6 col-6">
                                                                <b>Nationality: </b><p>{{$flight_booking_data['child_nationality'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Passport No: </b><p>{{$flight_booking_data['child_pp_no'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Date of expiry: </b><p>{{$flight_booking_data['child_doe'][$i]}}</p>
                                                            </div>
                                                        </div>
                                                        <hr class="mb-25">
                                                    @endfor
                                                    
                                                    @for($i=0; $i< $infant_count; $i++)
                                                        <div class="row">
                                                            <div>
                                                                <b>Infant {{$i+1}}</b>
                                                                @if($flight_booking_data['infant_gender'][$i] == "male")
                                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['infant_f_name'][$i]}}/{{$flight_booking_data['infant_l_name'][$i]}}</span>
                                                                @else
                                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$flight_booking_data['infant_f_name'][$i]}}/{{$flight_booking_data['infant_l_name'][$i]}}</span>
                                                                @endif
                                                            </div>
                                                            
                                                            <div class="col-md-6 col-6">
                                                                <b>DOB: </b><p>{{$flight_booking_data['infant_dob'][$i]}}</p>
                                                            </div> 
                                                            <div class="col-md-6 col-6">
                                                                <b>Nationality: </b><p>{{$flight_booking_data['infant_nationality'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Passport No: </b><p>{{$flight_booking_data['infant_pp_no'][$i]}}</p>
                                                            </div>
                                                            <div class="col-md-6 col-6">
                                                                <b>Date of expiry: </b><p>{{$flight_booking_data['infant_doe'][$i]}}</p>
                                                            </div>
                                                        </div>
                                                        <hr class="mb-25">
                                                    @endfor
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><b>Mobile: </b>{{$flight_booking_data['country_code']}} {{$flight_booking_data['mobile']}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><b>Email: </b>{{$flight_booking_data['email']}}</p>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                        @php
                            $pax_price = $groupTicket->price;
                            $infant_price = $groupTicket->infant_charge;
                            $adults_amount = $adult_count*$pax_price;
                            $childs_amount = $child_count*$pax_price;
                            $infants_amount = $infant_count*$infant_price;
                            $pax_total = $adults_amount+$childs_amount+$infants_amount;
                            $vat = $pax_total/10;
                            $total_amount = $pax_total+$vat;
                        @endphp
                        <div class="col-lg-5 col-md-5 mt-5" >
                            <div class="blog-sidebar tour-sidebar">
                                <div class="widget widget-contact" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <h5 class="widget-title">Payable</h5>
                                    <p class="bill-row"> {{$adult_count}}x Adults<b>{{$adults_amount}} BHD</b></p>
                                    <p class="bill-row"> {{$child_count}}x Childs<b>{{$childs_amount}} BHD</b></p>
                                    <p class="bill-row"> {{$infant_count}}x Infants<b>{{$infants_amount}} BHD</b></p>
                                    <p class="bill-row">VAT <b>{{$vat}} BHD</b></p>
                                    <p class="bill-row"><b class="text-start">Total</b> <b>{{$total_amount}} BHD</b></p>
                                    <div class="pay-continue-btns" >
                                        <button class="theme-btn style-two w-100 mt-15 mb-5" onclick="showPayButtons(this)">
                                            <span data-hover="Continue">Continue</span>
                                            <i class="fal fa-arrow-right"></i>
                                        </button>
                                        <div class="row justify-content-center align-items-center text-center position-relative d-none" id="payment-buttons">
                                            
                                            <div class="d-inline-block">
                                                <input type="checkbox" id="accept_terms"  />
                                                <label>I accept the <span id="TnCPop" class="text-primary">Terms and Condition</span></label>
                                            </div>
                                            <div class="p-5 position-absolute rounded text-white d-none" style="z-index:3; top: -7%;color: #fff;font-size: 10px;line-height: normal;background-color: #1a1a1a;" id="TnCMandatory">
                                                {{$TnC->terms}}
                                            </div>
                                            <a class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5" style="opacity:0.5">
                                                <span data-hover="Manual Payment">Manual Payment</span>
                                            </a>
                                        </div>
                                        <!--<div class="row justify-content-center align-items-center d-none" id="payment-buttons">
                                            <a href="{{url('visa-manual-payment')}}" class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5">
                                                <span data-hover="Manual Payment">Manual Payment</span>
                                                <i class="fas fa-money-bill-wave" style="transform:none;"></i>
                                            </a>
                                            <button class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5">
                                                <span data-hover="Card Payment">Card Payment</span>
                                                <i class="fas fa-credit-card" style="transform:none;"></i>
                                            </button>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Tour Details Area end -->
            
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        <script>
            function showPayButtons(elm){
                const pay_btns = document.getElementById('payment-buttons');
                elm.classList.add('d-none');
                pay_btns.classList.remove('d-none');
            }
            
            const acceptTermsCheckbox = document.getElementById("accept_terms");
            const alinks = acceptTermsCheckbox.parentElement.parentElement.getElementsByTagName('a');
            acceptTermsCheckbox.addEventListener("change", function () {
                if (acceptTermsCheckbox.checked) {
                    alinks[0].setAttribute("href", "{{url('flight-manual-payment')}}");
                    alinks[0].style.opacity="1";
                } else {
                    alinks[0].removeAttribute("href");
                     alinks[0].style.opacity="0.5";
                }
            });
            
            const TnCPoper = document.getElementById("TnCPop");
            TnCPoper.addEventListener("mouseover", function () {
                // console.log(document.getElementById('TnCMandatory').classList);
                document.getElementById('TnCMandatory').classList.remove('d-none');
            });
            document.getElementById('TnCMandatory').addEventListener("mouseout", function () {
                document.getElementById('TnCMandatory').classList.add('d-none');
            });
        </script>
        
        
    </body>
</html>