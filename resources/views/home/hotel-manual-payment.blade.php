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
                                    <li class="breadcrumb-item active">Hotel Manual Payment</li>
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
                    <div class="row align-items-center">
                        @php
                            $adult_price = $hotel->price_adult;
                            $child_price = $hotel->price_child;
                            $infant_price = $hotel->price_infant;
                            $adults_amount = $adult_count*$adult_price*$total_nights;
                            $childs_amount = $child_count*$child_price*$total_nights;
                            $infants_amount = $infant_count*$infant_price*$total_nights;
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
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-7 col-md-7">
                            <div class="tour-details-content">
                                <section class="popular-destinations-area rel z-1">
                                    <div class="container p-0">
                                        <div class="row justify-content-center align-items-center mt-25">
                                            <h6 class="text-center">Pay to the scanner and upload the payment screenshot here</h6>
                                            <div class="row justify-content-center align-items-center mt-25 mb-25 border-color-primary">
                                                <div class="col-md-6 text-center border rounded">
                                                    <h6 style="font-size:12px;">{{$manual_payment_detail->title}}</h6>
                                                    <h6 style="font-size:12px;">IBAN: <span class="fw-normal">{{$manual_payment_detail->iban}}</span></h6>
                                                    <h6 style="font-size:12px;">Benifit No: <span class="fw-normal">{{$manual_payment_detail->benifit_no}}</span></h6>
                                                </div>
                                            </div>
                                                
                                            <div class="col-md-6 col-6 mb-25 ">
                                                <div class="payment-scanner w-100 mb-15" style="background:url('public/storage/{{$manual_payment_detail->scanner}}'); height:300px;background-size:cover; background-position:center;"></div>
                                            </div>
                                            <div class="col-md-6  col-6 d-flex justify-content-center">
                                                <div class="d-flex flex-column justify-content-center align-items-center">
                            				        <div>
                            				            <img class="" id="imagePreview" style="display:none; height:300px;" />
                            				            <form method="post" action="{{url('post-manual-hotel-booking')}}" id="manual-order" enctype="multipart/form-data" class="p-3 text-center">
                            				                @csrf
                            				                <label for="pay-file-upload" class="pay-file-label" id="pay-file-Label">Upload screenshot</label>
                                                            <input type="file" id="pay-file-upload" class="d-none" name="payment_proof_img" accept=".png, .jpg, .jpeg" required onchange="showUploadedFile(this)" style="visibility:hidden;">
                            				            </form>
                            				        </div>
                            				        
                        						</div>
                                            </div>
                                            <div class="buttons-box row justify-content-center" id="proof-submit-button" style="display:none;">
                    				            <div class="col-md-6">
                        							<button class="theme-btn style-two w-100 mt-15 mb-5" onclick="proofSubmit()">
                                                        <span data-hover="Submit Payment Proof">Submit Payment Proof</span>
                                                        <i class="fal fa-arrow-right"></i>
                                                    </button>
                    							</div>
                    						</div>
                                        </div>
                                    </div>
                                </section>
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
            function showUploadedFile(elm){
            
                var file = elm.files[0];
            
                if (file) {
                    var reader = new FileReader();
                    
                    reader.onload = function(e) {
                        $('#imagePreview').show();
                        // $('#imagePreview').css('background-image', 'url('+ e.target.result +')');
                        $('#imagePreview').attr('src',  e.target.result );
                		$('#imagePreview').fadeIn(650);
                		$('#pay-file-Label').text('Change');
                		$('#proof-submit-button').show();
                    }
                    reader.readAsDataURL(file);
                }
            }
            
            function proofSubmit(){
                document.getElementById('manual-order').submit();
            }
        </script>
        
        
        
    </body>
</html>