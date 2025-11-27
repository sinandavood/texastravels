<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            <!-- Page Banner Start -->
            <!--
            <section class="page-banner-area pt-50 pb-35 rel z-1 bgs-cover" style="background-image: url(assets/images/banner/banner.jpg);">
                <div class="container">
                    <div class="banner-inner text-white mb-50">
                        <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Visa Countries</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                <li class="breadcrumb-item active">Visa</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </section>
            -->
            
            <section class="page-banner-two rel z-1">
                <div class="container-fluid">
                    <hr class="mt-0">
                    <div class="container">
                        <div class="banner-inner pt-15 pb-25">
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Visa Countries</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Visa</li>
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
            
            
            <!-- Tour Grid Area start -->
            <section class="tour-grid-page py-100 rel z-2">
                <div class="container">
                    <div class="row mx-3 justify-content-center">
                        @foreach($visa_countries as $visa_country)
                            <div class="col-xl-3 col-md-4 px-2">
                                <div class="destination-item style-two bgc-lighter pt-2" data-aos="flip-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image" style="width:100px;height:100px;border-radius:50%;">
                                        <img src="{{ asset('storage/'.$visa_country->image) }}" alt="Destination" style="height:100%;">
                                    </div>
                                    <div class="content">
                                        <h6><a href="{{url('/visa-select',$visa_country->country_id)}}">{{$visa_country->country}}</a></h6>
                                        <div class="destination-footer justify-content-center">
                                            <a href="{{url('/visa-select',$visa_country->country_id)}}" class="theme-btn style-two style-three">
                                                <span data-hover="Select">Select</span>
                                                <i class="fal fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            <!-- Tour Grid Area end -->
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>