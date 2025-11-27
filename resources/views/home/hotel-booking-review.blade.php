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
                                    <li class="breadcrumb-item active">Hotel Booking Review</li>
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
                            <div class="tour-details-content mb-10">
                                <h4>{{ $hotel->title }}</h4>
                                <h6>{{ $hotel->location }}</h6>
                                <b>{{ $hotel->address }}</b>
                                <h6>{{ $total_nights }} Nights [
                                    <span style="font-size:12px;">{{ \Carbon\Carbon::parse($hotel_booking_data['check_in'])->format('j M Y') }} - {{ \Carbon\Carbon::parse($hotel_booking_data['check_out'])->format('j M Y') }}</span>] 
                                </h6>
                            </div>
                            <hr class="mb-25">
                             <div class="col-lg-12">
                                <div class="blog-sidebar tour-sidebar">
                                    @for($i=0; $i< $adult_count; $i++)
                                        <div class="row">
                                            <div>
                                                <b>Adult {{$i+1}}</b>
                                                @if($hotel_booking_data['adult_gender'][$i] == "male")
                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['adult_f_name'][$i]}}/{{$hotel_booking_data['adult_l_name'][$i]}}</span>
                                                @else
                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['adult_f_name'][$i]}}/{{$hotel_booking_data['adult_l_name'][$i]}}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <hr class="mb-25">
                                    @endfor
                                    
                                    @for($i=0; $i< $child_count; $i++)
                                        <div class="row">
                                            <div>
                                                <b>Child {{$i+1}}</b>
                                                @if($hotel_booking_data['child_gender'][$i] == "male")
                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['child_f_name'][$i]}}/{{$hotel_booking_data['child_l_name'][$i]}}</span>
                                                @else
                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['child_f_name'][$i]}}/{{$hotel_booking_data['child_l_name'][$i]}}</span>
                                                @endif
                                            </div>
                                            
                                        </div>
                                        <hr class="mb-25">
                                    @endfor
                                    
                                    @for($i=0; $i< $infant_count; $i++)
                                        <div class="row">
                                            <div>
                                                <b>Infant {{$i+1}}</b>
                                                @if($hotel_booking_data['infant_gender'][$i] == "male")
                                                    <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['infant_f_name'][$i]}}/{{$hotel_booking_data['infant_l_name'][$i]}}</span>
                                                @else
                                                    <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<span style="text-transform:uppercase;">{{$hotel_booking_data['infant_f_name'][$i]}}/{{$hotel_booking_data['infant_l_name'][$i]}}</span>
                                                @endif
                                            </div>
                                            
                                        </div>
                                        <hr class="mb-25">
                                    @endfor
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><b>Mobile: </b>{{$hotel_booking_data['country_code']}} {{$hotel_booking_data['mobile']}}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><b>Email: </b>{{$hotel_booking_data['email']}}</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        @php
                            $adult_price = $hotel->price_adult;
                            $child_price = $hotel->price_child;
                            $infant_price = $hotel->price_infant;
                            $adults_amount = ($adult_count*$adult_price)*$total_nights;
                            $childs_amount = ($child_count*$child_price)*$total_nights;
                            $infants_amount = ($infant_count*$infant_price)*$total_nights;
                            $pax_total_amount = $adults_amount+$childs_amount+$infants_amount;
                            $vat = $pax_total_amount/10;
                            $total_amount = $pax_total_amount+$vat;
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
                                        
                                        <div class="row justify-content-center align-items-center text-center d-none position-relative" id="payment-buttons">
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
                                            <a href="" class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5">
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
                    alinks[0].setAttribute("href", "{{url('hotel-manual-payment')}}");
                    alinks[0].style.opacity="1";
                } else {
                    alinks[0].removeAttribute("href");
                     alinks[0].style.opacity="0.5";
                }
            });
            
            const TnCPoper = document.getElementById("TnCPop");
            TnCPoper.addEventListener("mouseover", function () {
                document.getElementById('TnCMandatory').classList.remove('d-none');
            });
            document.getElementById('TnCMandatory').addEventListener("mouseout", function () {
                document.getElementById('TnCMandatory').classList.add('d-none');
            });
        </script>
        
        
    </body>
</html>