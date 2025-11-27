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
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Hotel Booking Success</li>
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
                    <div class="row align-items-center justify-content-center">
                        <h6 class="text-success text-center"><i class="far fa-check-circle"></i> Hotel booking success!</h6>
                        @if($hotel_booking->status == "Pending")
                            <h5 class="text-center">Your Payment is Pending to Verify</h5>
                            <p class="text-center">We will verify your payment within 24 hours and update the booking status!</p>
                        @endif
                        <div class="col-lg-6 col-md-8">
                        <div class="blog-sidebar tour-sidebar">
                            <div class="widget">
                                <p>{{ $hotel_booking->hotel_details['title'] }} - {{ $hotel_booking->hotel_details['location'] }}</p>
                                @php
                                    $date1 = \Carbon\Carbon::createFromFormat('Y-m-d', $hotel_booking->check_in);
                                    $date2 = \Carbon\Carbon::createFromFormat('Y-m-d', $hotel_booking->check_out);
                                @endphp
                                <p>{{ $date1->diffInDays($date2) }} Nights</p>
                                <!--<b>Passengers: </b>-->
                                    <ul class="ps-2">
                                    @foreach($hotel_booking->passangers as $passanger)
                                       <li>{{$passanger->f_name}} {{$passanger->l_name}} ({{$passanger->pax_type}})</li>
                                    @endforeach
                                    </ul>
                                
                                <p><b>Payment Mode:</b> {{$hotel_booking->payment_method}}</p>
                                <p><b>Payment Status:</b> {{$hotel_booking->payment_status}}</p>
                                <p><b>Booking Status:</b> {{$hotel_booking->booking_status}}</p>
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