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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Terms & Conditions</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Terms & Conditions</li>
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
        <h6>Introduction</h6>
        <p>Welcome to Texas Travel & Tourism. By accessing or using our website or app, you agree to comply with and be bound by these Terms and Conditions. If you do not agree with any part of these terms, please do not use our services.</p>

        <h6>Services Offered</h6>
        <p>Texas Travel & Tourism provides services including, but not limited to:</p>
        <ul>
            <li>Flight Booking</li>
            <li>Visa Services</li>
            <li>Tour Packages</li>
            <li>Hotel Booking</li>
        </ul>
        <p>These services are subject to availability and may change without prior notice.</p>

        <h6>User Responsibilities</h6>
        <p><strong>Accuracy of Information:</strong> You agree to provide accurate and current information when making a booking or creating an account. Texas Travel & Tourism is not responsible for issues arising from incorrect information.</p>
        <p><strong>Age Requirement:</strong> Users must be at least 18 years old to use our services. Minors must have the consent of a parent or guardian.</p>

        <h6>Booking and Payments</h6>
        <p><strong>Reservations:</strong> All bookings are subject to availability. Texas Travel & Tourism reserves the right to accept or reject a booking at our discretion.</p>
        <p><strong>Payments:</strong> We accept major credit cards, debit cards, and online payment methods, including Benefit Pay. Payment must be completed at the time of booking to secure your reservation.</p>
        <p><strong>Currency:</strong> All transactions are processed in the currency stated at checkout.</p>

        <h6>Visa Services</h6>
        <p>Texas Travel & Tourism provides assistance with visa applications. However, the final decision lies with the respective embassy or consulate, and we cannot guarantee visa approval. All visa fees are non-refundable once the application has been submitted.</p>

        <h6>Limitation of Liability</h6>
        <p>Texas Travel & Tourism is not responsible for:</p>
        <ul>
            <li>Delays, cancellations, or changes in services provided by third-party providers, including airlines, hotels, or tour operators.</li>
            <li>Personal injury, loss, or damage incurred during travel or as a result of using our services.</li>
            <li>Any errors in pricing or descriptions of services on our website or app. We reserve the right to correct any such errors.</li>
        </ul>

        <h6>Intellectual Property</h6>
        <p>All content on our website and app, including text, images, graphics, and logos, is the property of Texas Travel & Tourism. Unauthorized use or reproduction of any content is prohibited.</p>

        <h6>Changes to Terms and Conditions</h6>
        <p>Texas Travel & Tourism reserves the right to modify these Terms and Conditions at any time. Any changes will be effective immediately upon posting on our website or app. It is your responsibility to review these terms periodically.</p>

        <h6>Governing Law</h6>
        <p>These Terms and Conditions are governed by and construed in accordance with the laws of the Kingdom of Bahrain. Any disputes arising out of or relating to these terms shall be subject to the exclusive jurisdiction of the Bahraini courts.</p>

        <h6>Contact Us</h2>
       <p>For any questions regarding these Terms and Conditions, please <strong><a href="/contact">Contact</a></strong> us:</p>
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