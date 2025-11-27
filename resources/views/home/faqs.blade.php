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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">FAQs</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">FAQs</li>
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
            
           
            
            
           <section class="faq-page-area pt-70 pb-85 rel z-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="section-title text-center counter-text-wrap mb-50" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <h2>Frequently Asked Questions</h2>
                            <p>Here, you'll find answers to common questions about our services, including 
                            flight booking, visa assistance, tour packages, and hotel reservations. Our goal is to make your travel 
                            planning as smooth and convenient as possible. If you need further assistance, our customer support team 
                            is always ready to help.</p>
                        </div>
                        <div class="accordion-one" id="faq-accordion">
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                       1. How do I book a flight on Texal Travel & Tourism?
                                    </button>
                                </h5>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>You can book a flight by entering your travel dates, destination, and other preferences
                                        on our booking page. Once you select your flight, you can proceed to checkout and receive 
                                        a booking confirmation.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        2. How do I book a tour or travel package?
                                    </button>
                                </h5>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>You can book a tour or travel package through our website in the "Tour" section, by calling our customer service, or by visiting our office. Our representatives will assist you in selecting the best options based on your preferences.</p>
                                        <ul class="list-style-two pt-10">
                                            <li>Experience Agency</li>
                                            <li>Professional Team</li>
                                            <li>Low Cost Travel</li>
                                            <li>Online Support 24/7</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                        3. What types of visas do you help with?
                                    </button>
                                </h5>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p> We provide assistance for tourist, business, and other travel visas depending on the destination. Our team guides you through the application process and required documents.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                        4. How long does the visa process take?
                                    </button>
                                </h5>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>Visa processing times vary by country and type of visa. Typically, it can take a few days to a few weeks. We’ll keep you updated on the process and advise on estimated timelines.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                        5. Can I customize a tour package?
                                    </button>
                                </h5>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>Yes, we offer customizable packages to suit your preferences. You can adjust activities, duration, and other elements to create the ideal itinerary. Contact us for assistance with customization.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                                        6. How do I book a tour package?
                                    </button>
                                </h5>
                                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>Browse our tour packages on the app or website, select your preferred package, and click “Book Now.” You’ll receive a confirmation once the booking is complete.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseSeven">
                                        7. How can I book a hotel through Texal Travel & Tourism?
                                    </button>
                                </h5>
                                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>Enter your destination, travel dates, and preferences, and browse available hotels. Select your preferred hotel, room type, and confirm your booking.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseEight">
                                        8. When will I receive my booking confirmation?
                                    </button>
                                </h5>
                                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>After completing your hotel reservation, you’ll receive an instant confirmation via email and in your app account.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseNine">
                                        9. What payment methods are accepted?
                                    </button>
                                </h5>
                                <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p>We accept major credit cards, debit cards, and various online payment methods, including Benefit Pay. All transactions are secure and encrypted to ensure your safety..</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h5 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTen">
                                        10.  Who should I contact if I have an issue with my booking?
                                    </button>
                                </h5>
                                <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                                    <div class="accordion-body">
                                        <p> Our customer service team is available 24/7 for support. You can reach us via phone or email through our website or app.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQs Area end -->
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>