<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            
            <section class="page-banner-two rel z-1">
                <div class="container-fluid">
                    <hr class="mt-0">
                    <div class="container">
                        <div class="banner-inner pt-15 pb-25">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Disclaimer</li>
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
            
           
            
            
            <section class="tour-list-page py-20 rel z-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <main>
        <h2 style="color: #333; text-align: center;">Disclaimer</h2>
    
    <h3 style="color: #444;">1. No Liability</h3>
    <p style="font-size: 14px; color: #555;">Texas Travel & Tourism shall not be held liable for any direct, indirect, incidental, or consequential damages resulting from the use of this website or reliance on its content.</p>
    
    <h3 style="color: #444;">2. External Links</h3>
    <p style="font-size: 14px; color: #555;">Our website may contain links to third-party sites. We do not endorse or assume responsibility for the content or policies of any external websites.</p>
    
    <h3 style="color: #444;">3. Service Availability</h3>
    <p style="font-size: 14px; color: #555;">We do our best to keep our services operational at all times, but we do not guarantee uninterrupted access to our website or services.</p>
    
    <h3 style="color: #444;">4. Flight & Refund Policy</h3>
    <p style="font-size: 14px; color: #555;">If you miss your flight, we will not provide any refunds. Please ensure timely arrival at the airport and verify all travel details in advance.</p>
    
    <h3 style="color: #444;">5. Customer Support & OTP Policy</h3>
    <p style="font-size: 14px; color: #555;">For any inquiries, please contact our support team directly. We will never request an OTP from any third party on your behalf. Do not share your OTP with anyone unless you have verified their identity.</p>
    
    <h3 style="color: #444;">6. Changes & Updates</h3>
    <p style="font-size: 14px; color: #555;">Texas Travel & Tourism reserves the right to modify this disclaimer at any time. Any changes will be posted on this page.</p>
    
    <h3 style="color: #444;">7. Contact Information</h3>
    <p style="font-size: 14px; color: #555;">For any questions regarding this disclaimer, please contact us at <strong>info@texastravelsbh.com</strong>.</p>
    </main>

                        </div>
                    </div>
                </div>
            </section>
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>