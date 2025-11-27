<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            <!-- Page Banner Start -->
            <section class="page-banner-area pt-50 pb-35 rel z-1 bgs-cover" style="background-image: url(assets/images/banner/banner.jpg);">
                <div class="container">
                    <div class="banner-inner text-white mb-50">
                        <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Our services</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                <li class="breadcrumb-item active">Services</li>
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
            
            
            <!-- Blog Area start -->
            <section class="blog-area pt-100 pb-70 rel z-1">
                <div class="container">
                    <!--<div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2>Read Latest News & Blog</h2>
                                <p>One site <span class="count-text plus" data-speed="3000" data-stop="34500">0</span> most popular experience you’ll remember</p>
                            </div>
                        </div>
                    </div>-->
                    <div class="row justify-content-center">
                        @foreach($services as $service)
                            <div class="col-xxl-4 col-lg-4">
                                <div class="blog-item style-two" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="content">
                                        <h5><a href="{{url('/service-detail',$service->service_id)}}">{{$service->title}}</a></h5>
                                        <p>{{$service->short_desc}}</p>
                                        <a href="{{url('/service-detail',$service->service_id)}}" class="theme-btn style-two bgc-primary">
                                            <span data-hover="Explore">Explore</span>
                                            <i class="fal fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            <!-- Blog Area end -->
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>