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
                                    <li class="breadcrumb-item active">Visa Application Review</li>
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
                    <div class="row">
                        <div class="col-lg-7 col-md-7">
                            <div class="tour-details-content">
                                <section class="popular-destinations-area rel z-1">
                                    <div class="container p-0">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-12">
                                                <div class="blog-sidebar tour-sidebar">
                                                   <h6>{{$visa_pack->visaCountry->country}} - {{$visa_pack->visaType->title}} - {{$visa_pack->title}}</h6>
                                                   <hr class="mb-25">
                                                   
                                                   <div class="row">
                                                        <div>
                                                            @if($visa_application_data['gender'] == "male")
                                                                <i class="fas fa-male" aria-hidden="true"></i> &nbsp;<b>{{$visa_application_data['f_name']}}/{{$visa_application_data['l_name']}}</b>
                                                            @else
                                                                <i class="fas fa-female" aria-hidden="true"></i> &nbsp;<b>{{$visa_application_data['f_name']}}/{{$visa_application_data['l_name']}}</b>
                                                            @endif
                                                        </div>
                                                        
                                                        <div class="col-md-6 col-6">
                                                            <b>DOB: </b><p>{{$visa_application_data['dob']}}</p>
                                                        </div> 
                                                        <div class="col-md-6 col-6">
                                                            <b>Nationality: </b><p>{{$visa_application_data['nationality']}}</p>
                                                        </div>
                                                        <div class="col-md-6 col-6">
                                                            <b>Passport No: </b><p>{{$visa_application_data['pp_no']}}</p>
                                                        </div>
                                                        <div class="col-md-6 col-6">
                                                            <b>Date of expiry: </b><p>{{$visa_application_data['doe']}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><b>Mobile: </b>{{$visa_application_data['country_code']}} {{$visa_application_data['mobile']}}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><b>Email: </b>{{$visa_application_data['email']}}</p>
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
                            $amount = $visa_pack->price;
                            $vat = $amount/10;
                            $total_amount = $amount+$vat;
                        @endphp
                        <div class="col-lg-5 col-md-5 mt-5" >
                            <div class="blog-sidebar tour-sidebar">
                                <div class="widget widget-contact" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <h5 class="widget-title">Payable</h5>
                                    <p class="bill-row">{{$visa_pack->visaCountry->country}} - {{$visa_pack->visaType->title}} - {{$visa_pack->title}} <b>{{$amount}} BHD</b></p>
                                    <p class="bill-row">VAT <b>{{$vat}} BHD</b></p>
                                    <p class="bill-row"><b class="text-start">Total</b> <b>{{$total_amount}} BHD</b></p>
                                    <div class="pay-continue-btns" >
                                        <button class="theme-btn style-two w-100 mt-15 mb-5" onclick="showPayButtons(this)">
                                            <span data-hover="Continue">Continue</span>
                                            <i class="fal fa-arrow-right"></i>
                                        </button>
                                        <div class="row justify-content-center align-items-center text-center d-none position-relative" id="payment-buttons">
                                            @if($visa_pack->terms)
                                                <div class="d-inline-block">
                                                    <input type="checkbox" id="accept_terms"  />
                                                    <label>I accept the <span id="TnCPop" class="text-primary">Terms and Condition</span></label>
                                                </div>
                                                <div class="p-5 position-absolute rounded text-white d-none" style="z-index:3; top: -7%;color: #fff;font-size: 10px;line-height: normal;background-color: #1a1a1a;" id="TnCMandatory">
                                                    {{$visa_pack->terms}}
                                                </div>
                                                
                                                <a class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5" style="opacity:0.5">
                                                    <span data-hover="Manual Payment">Manual Payment</span>
                                                 </a>
                                            @else
                                                <a href="{{url('visa-manual-payment')}}" class="theme-btn style-two bgc-secondary w-100 mt-15 mb-5">
                                                    <span data-hover="Manual Payment">Manual Payment</span>
                                                </a>
                                            @endif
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
                    alinks[0].setAttribute("href", "{{url('visa-manual-payment')}}");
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