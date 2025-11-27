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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Our Special Fares</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Flights</li>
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
            
           
            
            
            <section class="tour-list-page py-20 rel z-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="shop-shorter rel z-3">
                                <div class="sort-text mb-15">
                                    {{$group_tickets->count()}} Group Tickets Found
                                </div>
                            </div>
                            <div class="widget widget-search col-md-4 mb-3" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <form action="#" class="default-search-form">
                                    <input type="text" placeholder="Search" required="">
                                    <button type="submit" class="searchbutton far fa-search"></button>
                                </form>
                            </div>
                            
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                @foreach($group_tickets as $group_ticket)
                                    
                                    <div class="destination-item style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                        <div class="d-flex align-items-center justify-conent-center  p-3 flight-headpart" >
                                            <div class="feature-authors">
                                                <img src="public/storage/{{$group_ticket->airlines->image}}" class="me-0" style="object-fit:cover;" alt="Flights">
                                            </div>
                                            <div class="flights-row1">
                                                <div class="d-block ps-3">
                                                    <b style="font-size:12px;">{{$group_ticket->airlines->airline}}</b>
                                                    <p class="mb-0" style="font-size:12px;">{{$group_ticket->flight_no}}</p>
                                                </div>
                                                <div class="d-block ps-3">
                                                    @if($group_ticket->refund_type =="Non Refundable")
                                                        <b style="font-size:12px;" class="text-danger"><i class="fas fa-exclamation-circle"></i> {{$group_ticket->refund_type}}</b>
                                                    @elseif($group_ticket->refund_type =="Partial Refundable")
                                                        <b style="font-size:12px;" class="text-warning"><i class="fas fa-exclamation-circle"></i> {{$group_ticket->refund_type}}</b>
                                                    @else
                                                        <b style="font-size:12px;" class="text-success"><i class="fas fa-exclamation-circle"></i> {{$group_ticket->refund_type}}</b>
                                                    @endif
                                                    <p class="mb-0" style="font-size:12px;">Available seats <b>{{$group_ticket->seats}}</b></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content w-100 flight-content py-2 px-3">
                                            <div class="destination-header justify-content-between align-items-center w-100">
                                                <div class="text-center" style="max-width:40%;">
                                                    <span class="location m-0">{{ \Carbon\Carbon::parse($group_ticket->dep_date)->format('j M Y') }}</span>
                                                    <b class="location text-center m-0">{{$group_ticket->dep_time}}</b>
                                                    <span class="location m-0">{{$group_ticket->from_airport}}</span>
                                                    <!--<i class="fas fa-plane-departure"></i> -->
                                                </div>
                                                <div class="text-center">
                                                    <b class="location text-center">To</b>
                                                </div>
                                                <div class="text-center" style="max-width:40%;">
                                                    <span class="location m-0">{{ \Carbon\Carbon::parse($group_ticket->arv_date)->format('j M Y') }}</span>
                                                    <b class="location text-center m-0">{{$group_ticket->arv_time}}</b>
                                                    <span class="location m-0">{{$group_ticket->to_airport}} </span>
                                                    <!--<i class="fas fa-plane-arrival"></i>-->
                                                </div>
                                            </div>
    
                                            <ul class="blog-meta m-5 justify-content-between" style="font-size:14px; border-top:1px solid #e9e9e9;">
                                                @if($group_ticket->stops == "Non Stop") 
                                                    <li class="text-success"><i class="fas fa-flag"></i> {{$group_ticket->stops}}</li>
                                                @else
                                                    <li style="color:#f7921e;"><i class="far fa-flag"></i> {{$group_ticket->stops}}</li>
                                                @endif
                                                <li><i class="fas fa-suitcase-rolling"></i> {{$group_ticket->baggage}}</li>
                                            </ul>
                                            <div class="destination-footer mt-0">
                                                <span class="price"><span>{{$group_ticket->price}} BHD</span>&nbsp;</span>
                                                <button  class="theme-btn style-two style-three" onclick="showPaxSelector(this)"> <!--href="{{url('book-flight')}}"-->
                                                    <span data-hover="Book Now">Book Now</span>
                                                    <i class="fal fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Pax Count Selector PopUp -->
                                            <div class="row justify-content-center align-items center w-100 m-0 d-none pax-selector" style="position: absolute;z-index: 9;">
                                                <div class="p-25 col-md-5 col-10" style="position: relative;background-color: #fff;box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px; border-radius:6px;">
                                                    <form method="post" action="{{url('book-group-flight')}}" onsubmit="maxPaxChecker(event,this,{{$group_ticket->seats}})">
                                                        @csrf
                                                        <h6>Passangers:</h6>
                                                        <ul class="tickets clearfix row">
                                                            <div class="col-md-4 col-4">
                                                                <li>
                                                                    Adult
                                                                    <select name="adults" onchange="infantSetter(this)">
                                                                        @for($i=1; $i<=$group_ticket->seats; $i++)
                                                                            <option value="{{$i}}">{{$i}}</option>
                                                                        @endfor
                                                                    </select>
                                                                </li>
                                                            </div>
                                                            <div class="col-md-4 col-4">
                                                                <li>
                                                                    Child 
                                                                    <select name="childs">
                                                                        @for($i=0; $i<=$group_ticket->seats; $i++)
                                                                            <option value="{{$i}}">{{$i}}</option>
                                                                        @endfor
                                                                    </select>
                                                               </li>
                                                            </div>
                                                            <div class="col-md-4 col-4 infant-box">
                                                                <li>
                                                                    Infants 
                                                                    <select name="infants" class="infant-select">
                                                                        <option value="0">0</option>
                                                                        <option value="1">1</option>
                                                                    </select>
                                                               </li>
                                                            </div>
                                                        </ul>
                                                        <sapn style="color:#e11010; font-size:12px;" class="MaxPaxError"></sapn>
                                                        
                                                        <input type="hidden" name="group_ticket_id" value="{{$group_ticket->id}}" />
                                                        <div class="row mt-25">
                                                            <div class="col-md-6 col-6">
                                                                 <button type="button" class="theme-btn style-three px-2 py-0 cancel-pax" onclick="hidePaxSelector()"> <!--href="{{url('book-flight')}}"-->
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
                                        <!-- End Pax Count Selector PopUp -->
                                    </div>
                                    
                                @endforeach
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
                    </div>
                </div>
            </section>
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        <script>
            function showPaxSelector(elm){
                
                hidePaxSelector();
                
                const mainBox = elm.parentElement.parentElement.parentElement;
                if(mainBox.getElementsByClassName('pax-selector')[0].classList.contains('d-none')){
                    mainBox.getElementsByClassName('pax-selector')[0].classList.remove('d-none');
                }
            }
            
            function hidePaxSelector(){
                const all_pax_selectors = document.getElementsByClassName('pax-selector');
                const all_pax_selectors_count = all_pax_selectors.length;
                
                for(var i=0; i<all_pax_selectors_count; i++){
                    if(!(all_pax_selectors[i].classList.contains('d-none'))){
                        all_pax_selectors[i].classList.add('d-none');
                    }
                }
            }
            
            function maxPaxChecker(event,elm,available_seats){
               const MaxPaxError = elm.getElementsByClassName('MaxPaxError')[0];
               
                    var adults_count = Number(event.target.adults.value);
                    var childs_count = Number(event.target.childs.value);
                    
                    var total_pax = adults_count + childs_count;
                    
                    if(total_pax > available_seats){
                        event.preventDefault(); 
                        MaxPaxError.innerHTML = "Only "+available_seats+" seats available!";
                    }
                    else{
                        MaxPaxError.innerHTML = "";
                    }
                  
            }
            
            function infantSetter(elm){
                adults_count = elm.value;
                parentWrapper = elm.parentElement.parentElement.parentElement;
                var infant_box = parentWrapper.getElementsByClassName('infant-box')[0];
                var infant_selector = infant_box.getElementsByClassName('nice-select')[0].getElementsByClassName('list')[0];
                var ifant_select = infant_box.getElementsByTagName('select')[0];
                ifant_select.innerHTML = "";
                infant_selector.innerHTML = "";
                infant_box.getElementsByClassName('nice-select')[0].getElementsByClassName('current')[0].innerHTML = "0";
                for(var i=0; i<=adults_count; i++){
                    infant_selector.innerHTML += `<li data-value="${i}" class="option">${i}</li>`;
                    ifant_select.innerHTML += `<option value="${i}">${i}</option>`;
                }
            }

        </script>
        
    </body>
</html>