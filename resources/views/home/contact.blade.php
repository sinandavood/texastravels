<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            <!-- Page Banner Start -->
            <section class="page-banner-area pt-50 pb-35 rel z-1 bgs-cover" style="background-image: url(assets/images/banner/banner.jpg);">
                <div class="container">
                    <div class="banner-inner text-white">
                        <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Contact Us</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                                <li class="breadcrumb-item active">Contact Us</li>
                            </ol>
                        </nav>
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
            
            <!-- Contact Info Area start -->
            <section class="contact-info-area pt-100 rel z-1">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-4">
                            <div class="contact-info-content mb-30 rmb-55" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <div class="section-title mb-30">
                                    <h2>Let’s Talk Our Expert Travel Guides</h2>
                                </div>
                                <p>Our dedicated support team is always ready to assist you with any questions or issues, offering prompt and personalized solutions to meet your needs.</p>
                                <div class="features-team-box mt-40">
                                    <h6>85+ Expert Team member</h6>
                                    <div class="feature-authors">
                                        <img src="assets/images/features/feature-author1.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author2.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author3.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author4.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author5.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author6.jpg" alt="Author">
                                        <img src="assets/images/features/feature-author7.jpg" alt="Author">
                                        <span>+</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="contact-info-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" data-aos-delay="50">
                                        <div class="icon"><i class="fas fa-envelope"></i></div>
                                        <div class="content">
                                            <h5>Need Help & Support</h5>
                                            <div class="text"><i class="far fa-envelope"></i> <a href="mailto:info@texastravelsbh.com">info@texastravelsbh.com</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="contact-info-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" data-aos-delay="100">
                                        <div class="icon"><i class="fas fa-phone"></i></div>
                                        <div class="content">
                                            <h5>Need Any Urgent</h5>
                                            <div class="text"><i class="far fa-phone"></i> <a href="callto:+97333418666">+973 33418666</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="contact-info-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" data-aos-delay="50">
                                        <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                                        <div class="content">
                                            <h5>Address</h5>
                                            <div class="text"><i class="fal fa-map-marker-alt"></i>Building 120 Road 342, Manama, Bahrain</div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Contact Info Area end -->
            
            
            <!-- Contact Form Area start -->
            <section class="contact-form-area py-70 rel z-1" id="contact">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="comment-form bgc-lighter z-1 rel mb-30 rmb-55">
                                <form id="contactForm" class="contactForm" name="contactForm" action="{{url('post-message')}}" method="post" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                                    @csrf
                                    <div class="section-title">
                                        <h2>Get In Touch</h2>
                                    </div>
                                    <p>Do you have any query? Contact with us to get any support.</p>
                                    <div class="row mt-35">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Full Name</label>
                                                <input type="text" id="name" name="name" class="form-control" placeholder="Randy J. Thomas" value="" required data-error="Please enter your Name">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">Phone Number</label>
                                                <input type="text" id="phone" name="mobile" class="form-control" placeholder="Phone no. with country code" value="" required data-error="Please enter your Phone">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="email_id">Email Address</label>
                                                <input type="email" id="email_id" name="email_id" class="form-control" placeholder="Enter email" value="" required data-error="Please enter your Email">
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="messages">Your Message</label>
                                                <textarea name="messages" id="messages" class="form-control" rows="5" placeholder="Message" required data-error="Please enter your Message"></textarea>
                                                <div class="help-block with-errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-0">
                                               <!--<ul class="radio-filter mb-25">
                                                    <li>
                                                        <input class="form-check-input" type="radio" name="terms-condition" id="terms-condition">
                                                        <label for="terms-condition">Save my name, email, and website in this browser for the next time I comment.</label>
                                                    </li>
                                                </ul>-->
                                                <button type="submit" class="theme-btn style-two">
                                                    <span data-hover="Send Message">Send Message</span>
                                                    <i class="fal fa-arrow-right"></i>
                                                </button>
                                                <!--<div id="msgSubmit" class="hidden"></div>--> 
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="contact-images-part" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="50">
                                <div class="row">
                                    <div class="col-12">
                                        <img src="assets/images/contact/contact1.jpg" alt="Contact">
                                    </div>
                                    <div class="col-6">
                                        <img src="assets/images/contact/contact2.jpg" alt="Contact">
                                    </div>
                                    <div class="col-6">
                                        <img src="assets/images/contact/contact3.jpg" alt="Contact">
                                    </div>
                                </div>
                                <div class="circle-logo">
                                    <img src="assets/images/contact/icon.png" alt="Logo">
                                    <span class="title h2">Texas Travels</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Contact Form Area end -->
            
            
            <!-- Contact Map Start -->
            <div class="contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d31091041.33866661!2d41.09612171011213!3d17.96509410480465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d12.2611589!2d75.0999782!4m5!1s0x3e49af0037f95b89%3A0x1c8788ab32c64592!2stexas%20travel%20and%20tourism!3m2!1d26.2261323!2d50.586028!5e0!3m2!1sen!2sin!4v1740287324360!5m2!1sen!2sin" width="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <!-- Contact Map End -->
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        
    </body>
</html>