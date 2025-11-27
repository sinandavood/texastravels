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
                                    <li class="breadcrumb-item"><a href="{{url('tour-details',$tour->tour_id)}}">{{$tour->title}}</a></li>
                                    <li class="breadcrumb-item active">Customize Package</li>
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
                                <section class="popular-destinations-area pb-90 rel z-1">
                                    <div class="container p-0">
                                        <div class="row justify-content-center">
                                            @if(session('success_msg'))
                                                <div class="row justify-content-center mb-25 mt-25" >
                                                    <div class="col-md-6">
                                                        <div class="container mb-5">
                                                            <div class="search-filter-inner text-center" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-offset="50">
                                                                <h6 class="text-success text-center w-100"><i class="far fa-check-circle"></i> We will get back you soon! Thankyou</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif  
                
                                            <div class="col-lg-12">
                                                <!--<div class="col-lg-4 col-md-8 col-sm-10 rmt-75">-->
                                                    <div class="blog-sidebar tour-sidebar">
                                                       
                                                        <div class="widget widget-booking" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                                            <div class="text-center">
                                                                <h4>We can shecdule special for you!</h4>
                                                                <h6>Let us know your side</h6>
                                                            </div>
                                                            <hr class="mb-25">

                                                            <form action="{{url('customize-tour-package')}}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="row mt-35">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="days">Days</label>
                                                                            <input type="number" id="days" name="days" class="form-control" placeholder="No.of tour days" min="1" required data-error="Please enter No.of tour days ">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Prefering Date</label>
                                                                            <div class="date mb-25">
                                                                                <input type="date" name="travel_date" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="row mb-10">
                                                                        <div class="col-md-2 col-4">
                                                                            <span class="title">Adult</span>
                                                                            <select name="adults" id="ad_guests">
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                                <option value="6">6</option>
                                                                                <option value="7">7</option>
                                                                                <option value="8">8</option>
                                                                                <option value="9">9</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2 col-4">
                                                                            <span class="title">Child</span>
                                                                            <select name="childs" id="ch_guests">
                                                                                <option value="0">0</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                                <option value="6">6</option>
                                                                                <option value="7">7</option>
                                                                                <option value="8">8</option>
                                                                                <option value="9">9</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2 col-4">
                                                                            <span class="title">Infant</span>
                                                                            <select name="infants" id="inf_guests">
                                                                                <option value="0">0</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                                <option value="6">6</option>
                                                                                <option value="7">7</option>
                                                                                <option value="8">8</option>
                                                                                <option value="9">9</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-9">
                                                                        <div class="form-group">
                                                                            <label for="email">Any Special Instruction</label>
                                                                            <textarea cols="4" class="p-2" name="instruction"></textarea>
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <input type="hidden" name="tour_id" value="{{$tour->id}}" >
                                                                    
                                                                    
                                                                    <hr class="mb-25">
                                                                    <h6>Contact Details:</h6>
                                                                    
                                                                    <div class="col-md-2 col-3 pe-0">
                                                                        <div class="form-group">
                                                                            <label for="code">Code</label>
                                                                            <select name="country_code" class="form-control" style="padding: 7px";>
                                            									    @foreach($sortedCountries as $country)
                                                                                        @if(isset($country['idd']['root']))
                                                                                            <option  value="{{ $country['cca2'] }} {{ $country['idd']['root'] }}{{ isset($country['idd']['suffixes'][0]) ? $country['idd']['suffixes'][0] : '' }}"
                                                                                                {{ $country['cca2'] === $userCountryCode ? 'selected' : '' }}>
                                                                                            {{ $country['cca2'] }} ({{ $country['idd']['root'] }}{{ isset($country['idd']['suffixes'][0]) ? $country['idd']['suffixes'][0] : '' }})
                                                                                        @endif
                                                                                    @endforeach
                                                                            </select>
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 col-9 ps-1">
                                                                        <div class="form-group">
                                                                            <label for="mobile">Mobile Number</label>
                                                                            <input type="text" id="mobile" name="mobile" class="form-control" placeholder="Mobile No." value="{{auth()->user()->mobile}}" required data-error="Please enter Mobile number">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="email">Email Id</label>
                                                                            <input type="email" id="email" name="email" class="form-control" placeholder="Email Id" value="{{auth()->user()->email}}" required data-error="Please enter Email id">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                </div>
                                                                
                                                                <div class="row justify-content-center">
                                                                    <div class="col-md-4">
                                                                        <button type="submit" class="theme-btn style-two w-100 mt-15 mb-5">
                                                                            <span data-hover="Submit Enquiry">Submit Enquiry</span>
                                                                            <i class="fal fa-arrow-right"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <!--
                                                                <div class="text-center">
                                                                    <a href="contact.html">Need some help?</a>
                                                                </div>
                                                                -->
                                                            </form>
                                                        </div>
                                                    </div>
                                                <!--</div>-->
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
        
        <script>
            function validateDoc(elm){
                const file = elm.files[0];
                const maxSize = 2 * 1024 * 1024;
                
                if(file && file.type === 'application/pdf' && file.size <= maxSize) {
                   elm.parentElement.getElementsByClassName('with-errors')[0].innerHTML="";
                }
                else{
                    elm.parentElement.getElementsByClassName('with-errors')[0].innerHTML="Document should be a <b>PDF</b> of less than <b>2MB</b> size!";
                }
            }
        </script>
        
    </body>
</html>