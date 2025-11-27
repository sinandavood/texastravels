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
                            <!--<h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50"></h2>-->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Tour Details</li>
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
            
            @php
                $tour_descriptions = explode('/',$tour->description);
                $tour_activities = explode('/',$tour->activities);
                $tour_includings = explode('/',$tour->included);
                $tour_excludings = explode('/',$tour->excluded);
            @endphp
            
            
                        <!-- Pax Count Selector PopUp -->
                        <div class="popUpWrapper row justify-content-center align-items-center w-100 d-none" id="pax-selector" style="position: absolute;z-index: 999;height: 100%;background: #00000066; --bs-gutter-x: 0;">
                            <div class="row justify-content-center align-items-center w-100 m-0 pax-selector" style="" >
                                <div class="p-25 col-md-5 col-10" style="position: relative;background-color: #fff;box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px; border-radius:6px;">
                                    <form method="post" action="{{url('book-tour')}}" >
                                        @csrf
                                        <h6>Passangers:</h6>
                                        <ul class="tickets clearfix row">
                                            <div class="col-md-4 col-4">
                                                <li>
                                                    Adult
                                                    <select name="adults" >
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
                                                </li>
                                            </div>
                                            <div class="col-md-4 col-4">
                                                <li>
                                                    Child 
                                                    <select name="childs">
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
                                               </li>
                                            </div>
                                            <div class="col-md-4 col-4 infant-box">
                                                <li>
                                                    Infants 
                                                    <select name="infants" class="infant-select">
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
                                               </li>
                                            </div>
                                        </ul>

                                        <input type="hidden" name="tour_id" value="{{$tour->id}}" />
                                        <div class="row mt-25">
                                            <div class="col-md-6 col-6">
                                                 <button type="button" class="theme-btn style-three px-2 py-0 cancel-pax" onclick="hidePaxSelector2()"> <!--href="{{url('book-flight')}}"-->
                                                    <span data-hover="Cancel">Cancel</span>
                                                    <i class="fal fa-close"></i>
                                                </button>
                                            </div>
                                            <div class="col-md-6 col-6">
                                                 <button type="submit" class="theme-btn style-three px-2 py-0"> <!--href="{{url('book-flight')}}"-->
                                                    <span data-hover="Continue">Continue</span>
                                                    <i class="fal fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- End Pax Count Selector PopUp -->
                        
                        
            <!-- Tour Header Area start -->
            <section class="tour-header-area rel z-1">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-xl-6 col-lg-7">
                            <div class="tour-header-content mb-15" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                                <span class="location d-inline-block mb-10 me-3"><i class="fal fa-map-marker-alt"></i> {{$tour->location}}</span>
                                <span class="location d-inline-block mb-10"><i class="fal fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($tour->start_date)->format('j M Y') }} - {{ \Carbon\Carbon::parse($tour->end_date)->format('j M Y') }}
                                </span>
                                <div class="section-title pb-5">
                                    <h2>{{$tour->title}}</h2>
                                    <h6>{{$tour->price}} BHD <span style="font-size:14px; font-weight:400;">/Person</span></h6>
                                    <div class="ratting">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="tour-activities mt-30 mb-5">
                                @foreach($tour_activities as $tour_activity)
                                    @if($tour_activity != "")
                                        <div class="tour-activity-item">
                                            <i class="far fa-check-square" style="font-size:18px;"></i>
                                            <b>{{$tour_activity}}</b>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-4 col-md-12">
                            <div class="gallery-item">
                                <img src="public/storage/{{$tour->image}}" alt="Texas Tours and Travels">
                            </div>
                            <div class="row mb-3 justify-content-center align-items-center">
                                <div class="col-md-10">
                                    <a href="{{url('tour-gallery',$tour->tour_id)}}" class="theme-btn style-two bgc-secondary w-100">
                                        <span data-hover="More Photos">More Photos</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="row justify-content-center align-items-center">
                                <div class="col-md-6 col-6 p-1">
                                    <button class="theme-btn style-two bgc-primary w-100" onclick="showPaxSelector2()">
                                        <span data-hover="Book Now">Book Now</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </button>
                                </div>
                                <div class="col-md-6 col-6 p-1">
                                    <a href="{{url('customize-tour',$tour->tour_id)}}" class="theme-btn style-two bgc-primary w-100">
                                        <span data-hover="Customize">Customize</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <hr class="mt-50 mb-70">
                </div>
            </section>
            <!-- Tour Header Area end -->
            
            <!-- Tour Details Area start -->
            <section class="tour-details-page pb-100">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="tour-details-content">
                                
                                @foreach($tour_descriptions as $tour_description)
                                    <p>{{$tour_description}}</p>
                                @endforeach
                                <div class="row pb-55">
                                    <div class="col-md-6">
                                        <div class="tour-include-exclude mt-30">
                                            <h5>Included</h5>
                                            <ul class="list-style-one check mt-25">
                                                @foreach($tour_includings as $tour_including)
                                                    @if($tour_including != "")
                                                        <li><i class="far fa-check"></i> {{$tour_including}}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="tour-include-exclude mt-30">
                                            <h5>Excluded</h5>
                                            <ul class="list-style-one mt-25">
                                                @foreach($tour_excludings as $tour_excluding)
                                                    @if($tour_excluding != "")
                                                        <li><i class="far fa-times"></i> {{$tour_excluding}}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h3>Itinerary</h3>
                            <div class="accordion-two mt-25 mb-60" id="faq-accordion-two">
                                @foreach($tour->tourDayActivities as $tour_activity)
                                    <div class="accordion-item">
                                        <h5 class="accordion-header">
                                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo{{$tour_activity->id}}">
                                               {{$tour_activity->day}}
                                            </button>
                                        </h5>
                                        <div id="collapseTwo{{$tour_activity->id}}" class="accordion-collapse collapse" data-bs-parent="#faq-accordion-two">
                                            <div class="accordion-body">
                                                <p>{{$tour_activity->activity}}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="col-md-4">
                                <button type="button" class="theme-btn style-two w-100 mt-15 mb-5" onclick="showPaxSelector2()">
                                    <span data-hover="Book Now">Book Now</span>
                                    <i class="fal fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                            <div class="blog-sidebar tour-sidebar">
                               
                               <!--
                                <div class="widget widget-booking" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <h5 class="widget-title">Tour Booking</h5>
                                    <form action="#">
                                        <div class="date mb-25">
                                            <b>From Date</b>
                                            <input type="date">
                                        </div>
                                        <hr>
                                        <div class="time py-5">
                                            <b>Time :</b>
                                            <ul class="radio-filter">
                                                <li>
                                                    <input class="form-check-input" checked type="radio" name="time" id="time1">
                                                    <label for="time1">12:00</label>
                                                </li>
                                                <li>
                                                    <input class="form-check-input" type="radio" name="time" id="time2">
                                                    <label for="time2">08:00</label>
                                                </li>
                                            </ul>
                                        </div>
                                        <hr class="mb-25">
                                        <h6>Tickets:</h6>
                                        <ul class="tickets clearfix">
                                            <li>
                                                Adult (18- years) <span class="price">$28.50</span>
                                                <select name="18-" id="18-">
                                                    <option value="value1">01</option>
                                                    <option value="value1">02</option>
                                                    <option value="value1" selected>03</option>
                                                </select>
                                            </li>
                                            <li>
                                                Adult (18+ years) <span class="price">$50.40</span>
                                                <select name="18+" id="18+">
                                                    <option value="value1">01</option>
                                                    <option value="value1">02</option>
                                                    <option value="value1">03</option>
                                                </select>
                                            </li>
                                        </ul>
                                        <hr class="mb-25">
                                        <h6>Add Extra:</h6>
                                        <ul class="radio-filter pt-5">
                                            <li>
                                                <input class="form-check-input" checked type="radio" name="AddExtra" id="add-extra1">
                                                <label for="add-extra1">Add service per booking <span>$50</span></label>
                                            </li>
                                            <li>
                                                <input class="form-check-input" type="radio" name="AddExtra" id="add-extra2">
                                                <label for="add-extra2">Add service per personal <span>$24</span></label>
                                            </li>
                                        </ul>
                                        <hr>
                                        <h6>Total: <span class="price">$74</span></h6>
                                        <button type="submit" class="theme-btn style-two w-100 mt-15 mb-5">
                                            <span data-hover="Book Now">Book Now</span>
                                            <i class="fal fa-arrow-right"></i>
                                        </button>
                                        <div class="text-center">
                                            <a href="contact.html">Need some help?</a>
                                        </div>
                                    </form>
                                </div>
                                -->
                                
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
            function showPaxSelector2(){
                
                hidePaxSelector2();
                
                const paxSelector = document.getElementById('pax-selector');
                if(paxSelector.classList.contains('d-none')){
                    paxSelector.classList.remove('d-none');
                    document.getElementsByTagName('body')[0].style.overflow="hidden";
                }
                paxSelector.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            function hidePaxSelector2(){
                const paxSelector = document.getElementById('pax-selector');
                    if(!(paxSelector.classList.contains('d-none'))){
                        paxSelector.classList.add('d-none');
                        document.getElementsByTagName('body')[0].style.overflow="auto";
                }
            }
        </script>
        
    </body>
</html>