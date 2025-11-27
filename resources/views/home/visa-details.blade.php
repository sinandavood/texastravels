<!DOCTYPE html>
<html lang="zxx">
    <head>
        <base href="../public">
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="description" content="">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
        <!-- Title -->
        <title>Ravelo - Travel & Tour Booking HTML Template</title>
        <!-- Favicon Icon -->
        <link rel="shortcut icon" href="assets/images/logos/favicon.png" type="image/x-icon">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <!-- Flaticon -->
        <link rel="stylesheet" href="assets/css/flaticon.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="assets/css/fontawesome-5.14.0.min.css">
        <!-- Bootstrap -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <!-- Magnific Popup -->
        <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
        <!-- Nice Select -->
        <link rel="stylesheet" href="assets/css/nice-select.min.css">
        <!-- Animate -->
        <link rel="stylesheet" href="assets/css/aos.css">
        <!-- Slick -->
        <link rel="stylesheet" href="assets/css/slick.min.css">
        <!-- Main Style -->
        <link rel="stylesheet" href="assets/css/style.css">
        
    </head>
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            <!-- Page Banner Start -->
            <section class="page-banner-two rel z-1">
                <div class="container-fluid">
                    <hr class="mt-0">
                    <div class="container">
                        <div class="banner-inner pt-15 pb-25">
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">{{$visa_country->country}} - {{$visa_type_details->title}}</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Visa Apply</li>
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
                        <div class="col-lg-8">
                            <div class="tour-details-content">
                                <h3>Visa Details</h3>
                                @php
                                    $visa_descriptions = explode('/',$visa_type_details->description);
                                @endphp
                                
                                @foreach($visa_descriptions as $visa_description)
                                    <p>{{$visa_description}}</p>
                                @endforeach
                                
                                <section class="popular-destinations-area pt-100 pb-90 rel z-1">
                                    <div class="container p-0">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-12">
                                                <div class="section-title text-center counter-text-wrap mb-40" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                                   
                                                    <ul class="destinations-nav mt-30">
                                                        <li data-filter="*" class="active">Show All</li>
                                                        @foreach($visa_packs as $visa_pack)
                                                            <li data-filter=".val{{$visa_pack->id}}">{{$visa_pack->title}}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="container p-0 visa-packs" style="height:600px; overflow-x:hidden; overflow-y:auto;">
                                            <div class="row gap-10 destinations-active justify-content-center">
                                                @foreach($visa_packs as $visa_pack)
                                                    <div class="col-md-12 item val{{$visa_pack->id}}">
                                                        <div class="tour-include-exclude mt-30">
                                                            <h5>{{$visa_pack->title}} </h5> 
                                                            <span style="color: var(--primary-color);"> {{$visa_pack->price}} BHD</span>
                                                            @php
                                                                $visa_pack_descriptions = explode('/',$visa_pack->description);
                                                                $visa_pack_points = explode('/',$visa_pack->details_points);
                                                            @endphp
                                                            @foreach($visa_pack_descriptions as $visa_pack_description)
                                                                <p>{{$visa_pack_description}}</p>
                                                            @endforeach
                                                            
                                                            <ul class="list-style-one check mt-25">
                                                                @foreach($visa_pack_points as $visa_pack_point)
                                                                    @if($visa_pack_point != "")
                                                                        <li><i class="far fa-check"></i> {{$visa_pack_point}}</li>
                                                                    @endif
                                                                @endforeach
                                                            </ul>
                                                            <a href="{{url('visa-apply',$visa_pack->pack_id)}}" class="theme-btn style-two bgc-secondary">
                                                                <span data-hover="Apply Now">Apply Now</span>
                                                                <i class="fal fa-arrow-right"></i>
                                                            </a>
                                                        </div>
                                                        
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                            <div class="blog-sidebar tour-sidebar">
                                <div class="widget widget-contact" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <h5 class="widget-title">Need Help?</h5>
                                    <ul class="list-style-one">
                                        <li><i class="far fa-envelope"></i> <a href="emilto:helpxample@gmail.com">helpxample@gmail.com</a></li>
                                        <li><i class="far fa-phone-volume"></i> <a href="callto:+000(123)45688">+000 (123) 456 88</a></li>
                                    </ul>
                                </div>
                                
                                <div class="widget widget-cta" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="content text-white">
                                        <span class="h6">Explore The World</span>
                                        <h3>Best Tourist Place</h3>
                                        <a href="tour-grid.html" class="theme-btn style-two bgc-secondary">
                                            <span data-hover="Explore Now">Explore Now</span>
                                            <i class="fal fa-arrow-right"></i>
                                        </a>
                                    </div>
                                    <div class="image">
                                        <img src="assets/images/widgets/cta-widget.png" alt="CTA">
                                    </div>
                                    <div class="cta-shape"><img src="assets/images/widgets/cta-shape3.png" alt="Shape"></div>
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
        
    </body>
</html>