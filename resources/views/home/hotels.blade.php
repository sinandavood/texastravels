<!DOCTYPE html>
<html lang="zxx">
    @include('home.head')
    
    <body>
        <div class="page-wrapper">
            
            @include('home.header')
            
            
            <section class="page-banner-two rel z-1 ">
                <div class="container-fluid">
                    <hr class="mt-0">
                    <div class="container">
                        <div class="banner-inner pt-15 pb-25">
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Hotels</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Hotels</li>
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
            
            <!-- Pax Count Selector PopUp -->
                        <div class="popUpWrapper row justify-content-center align-items-center w-100 d-none pt-100" id="pax-selector" style="position: absolute;z-index: 999; --bs-gutter-x: 0;">
                            <div class="row justify-content-center align-items-center w-100 m-0 pax-selector" style="" >
                                <div class="p-25 col-md-5 col-10" style="position: relative;background-color: #fff;box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px; border-radius:6px;">
                                    <form method="post" action="{{url('book-hotel')}}" >
                                        @csrf
                                        <!--<h6>Passangers:</h6>-->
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
                                            
                                            <div class="col-md-6 col-6">
                                                <li>
                                                    Check In
                                                    <input type="date" name="checkin"  class="p-1" style="font-size:12px;" value="{{date('Y-m-d') }}" />
                                                </li>
                                            </div>
                                            @php
                                            $tommorow = date('Y-m-d', strtotime('+1 day'));
                                            @endphp
                                            <div class="col-md-6 col-6">
                                                <li>
                                                    Check Out
                                                    <input type="date" name="checkout" class="p-1" style="font-size:12px;" value="{{$tommorow}}" />
                                                </li>
                                            </div>
                                        </ul>

                                        <input type="hidden" id="hotel_ID" name="hotel_id" value="" />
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
                        <!-- End Pax Count Selector PopUp  -->
            
            
            
            
            <section class="hotel-area bgc-black py-100 rel z-1">
                <div class="container-fluid">
                    <!--<div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title text-white text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2>Discover the World's Class Top Hotel</h2>
                                <p>One site <span class="count-text plus" data-speed="3000" data-stop="34500">0</span> most popular experience you’ll remember</p>
                            </div>
                        </div>
                    </div>-->
                    <div class="row justify-content-center">
                        @foreach($hotels as $hotel)
                        <div class="col-xxl-6 col-xl-8  col-lg-10">
                            <div class="destination-item style-three" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <div class="content pe-3">
                                    <span class="location"><i class="fal fa-map-marker-alt"></i> {{$hotel->location}}</span>
                                    <h5><a href="#">{{$hotel->title}}</a></h5>
                                    @php
                                        $facility = explode('/',$hotel->facilities);
                                    @endphp
                                    <ul class="list-style-one">
                                        @for($i=0; $i< 4; $i++)
                                            @if($facility[$i] != "") 
                                                @if($facility[$i] == "Free Wifi")
                                                    <li><i class="fal fa-router"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Air conditioning")
                                                    <li><i class="fal fa-snowflake"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Family Rooms")
                                                    <li><i class="fal fa-user-friends"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Parking")
                                                    <li><i class="fal fa-parking"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Media & Technology")
                                                    <li><i class="fal fa-tv"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Swimming Pool")
                                                    <li><i class="fal fa-swimming-pool"></i> {{$facility[$i]}}</li>
                                                @elseif($facility[$i] == "Cleaning Services")
                                                    <li><i class="fal fa-soap"></i> {{$facility[$i]}}</li>
                                                @endif
                                            @endif
                                        @endfor
                                        <!--<li><i class="fal fa-hat-chef"></i> 1 kitchen</li>-->
                                        <!--<li><i class="fal fa-bath"></i> 2 Wash room</li>-->
                                        <!--<li><i class="fal fa-router"></i> Internet</li>-->
                                    </ul>
                                    <div class="destination-footer">
                                        <span class="price"><span>{{$hotel->price_adult}} BHD</span>/per night</span>
                                        <span class="read-more" role="button" onclick="showPaxSelector3('{{$hotel->id}}')">Book Now <i class="fal fa-angle-right"></i></span>
                                    </div>
                                </div>
                                <div class="image">
                                    <!--<div class="ratting"><i class="fas fa-star"></i> 4.8</div>-->
                                    <!--<a href="#" class="heart"><i class="fas fa-heart"></i></a>-->
                                    <img src="public/storage/{{$hotel->image}}" alt="Hotel">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                </div>
            </section>
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        <script>
            function showPaxSelector3(id){
                
                hidePaxSelector2();
                
                const paxSelector = document.getElementById('pax-selector');
                document.getElementById('hotel_ID').value = id;
                if(paxSelector.classList.contains('d-none')){
                    paxSelector.classList.remove('d-none');
                    document.getElementsByTagName('body')[0].style.overflow="hidden";
                }
                paxSelector.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                console.log(document.getElementById('hotel_ID').vlaue);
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
