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
                                    <li class="breadcrumb-item active">Privacy Policy</li>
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
        <h2 style="color: #333; text-align: center;">Privacy Policy</h2>
    
    <p style="font-size: 14px; color: #555;">At Texas Travel & Tourism, we are committed to protecting your privacy. This Privacy Policy outlines how we collect, use, and safeguard your information when you use our services.</p>
    
    <h3 style="color: #444;">1. Information We Collect</h3>
    <p style="font-size: 14px; color: #555;">We may collect personal information such as your name, email address, phone number, and payment details when you book our travel services.</p>
    
    <h3 style="color: #444;">2. How We Use Your Information</h3>
    <p style="font-size: 14px; color: #555;">Your information is used to process bookings, provide customer support, and improve our services. We do not sell or share your data with third parties without your consent.</p>
    
    <h3 style="color: #444;">3. Data Security</h3>
    <p style="font-size: 14px; color: #555;">We implement industry-standard security measures to protect your personal data from unauthorized access, alteration, or disclosure.</p>
    
    <h3 style="color: #444;">4. Cookies</h3>
    <p style="font-size: 14px; color: #555;">Our website may use cookies to enhance user experience. You can manage cookie preferences through your browser settings.</p>
    
    <h3 style="color: #444;">5. Third-Party Links</h3>
    <p style="font-size: 14px; color: #555;">Our website may contain links to third-party sites. We are not responsible for the privacy practices of these external websites.</p>
    
    <h3 style="color: #444;">6. Your Rights</h3>
    <p style="font-size: 14px; color: #555;">You have the right to access, modify, or delete your personal data. Contact us if you wish to exercise these rights.</p>
    
    <h3 style="color: #444;">7. Contact Us</h3>
    <p style="font-size: 14px; color: #555;">For any privacy-related concerns, please contact us at <strong>support@texaltravel.com</strong>.</p>
    
    <p style="font-size: 12px; text-align: center; color: #777;">&copy; 2025 Texas Travel & Tourism. All Rights Reserved.</p>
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