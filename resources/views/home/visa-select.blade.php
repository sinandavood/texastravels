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
            
            <!-- Popular Activity Area start -->
            <section class="popular-activity-area bgc-lighter br-10 pt-100 pb-70 rel z-1">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title text-center counter-text-wrap mb-45" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2>{{$visa_country[0]->country}} Visa</h2> 
                                <p>For {{$visa_country[0]->country}} <span class="count-text" data-speed="3000" data-stop="{{$visa_types->count()}}" style="padding: 1px 8px;">0</span> types of visa available</p>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        @foreach($visa_types as $visa_type)
                            <div class="col-xl-4 col-md-6" data-aos="flip-up" data-aos-duration="1500" data-aos-offset="50">
                                <div class="activity-item">
                                    
                                    <div class="content">
                                        <h5><a href="{{url('visa-details',$visa_type->visa_type_id)}}">{{$visa_type->title}}</a></h5>
                                        <a href="{{url('visa-details',$visa_type->visa_type_id)}}">
                                            <span class="time">{{$visa_type->visaPacks->count()}} Types of {{$visa_type->title}} available </span>
                                        </a>
                                    </div>
                                    <div class="right-btn">
                                        <a href="{{url('visa-details',$visa_type->visa_type_id)}}" class="more"><i class="fas fa-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        
                    </div>
                </div>
            </section>
            <!-- Popular Activity Area end -->
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>