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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Flights result</h2>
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
                                    @if($flight_search_response["Response"])
                                        {{count($flight_search_response["Response"])}} Fares Found
                                    @else
                                        No fares found for your search
                                    @endif
                                </div>
                            </div>

                            @if($flight_search_response["Response"])
                                <div class="widget widget-search col-md-4 mb-3" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <form action="#" class="default-search-form">
                                        <input type="text" placeholder="Search" required="">
                                        <button type="submit" class="searchbutton far fa-search"></button>
                                    </form>
                                </div>
                                
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                    @foreach($flight_search_response["Response"] as $key => $flight_fare)
                                        @php
                                            //$airline_code = $flight_fare["Trips"][0]["ValidatingAirline"]; 
                                            $fsc = $flight_fare["FSC"];
                                            $airline_code = $flight_fare["Trips"][0]["FlightSegments"][0]["OperatingAirline"];
                                            $refundable = $flight_fare["Trips"][0]["IsRefundable"];
                                            
                                            $checkin_baggage = $flight_fare["Trips"][0]["FlightSegments"][0]["BaggageInfo"]["QuantityAllowed"];
                                            $checkin_baggage = $checkin_baggage ? $checkin_baggage." Kg" : "0 Kg";
                                            $cabin_baggage = $flight_fare["Trips"][0]["FlightSegments"][0]["BaggageInfo"]["CabinBaggageDetail"];
                                            $cabin_baggage = $cabin_baggage ? $cabin_baggage : "0 kg";
                                            $price = $flight_fare["PriceSummary"]["PriceTotal"];
                                        @endphp
                                        
                                        <div class="destination-item style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                            
                                            <div class="content w-100 flight-content py-2 px-3">
                                                <div class="">
                                                    @foreach($flight_fare["Trips"] as $trip)
                                                        @php
                                                            $departure_date = \Carbon\Carbon::createFromFormat('dmy', $trip["FlightSegments"][0]["DepartureDate"])->format('d M Y');
                                                            $departure_time = \Carbon\Carbon::createFromFormat('Hi', $trip["FlightSegments"][0]["DepartureTime"])->format('H:i');
                                                            $arrival_time = \Carbon\Carbon::createFromFormat('Hi', end($trip["FlightSegments"])["ArrivalTime"])->format('H:i');
                                                            $arrival_date = \Carbon\Carbon::createFromFormat('dmy',end($trip["FlightSegments"])["ArrivalDate"])->format('d M Y');
                                                            $origin = $trip["FlightSegments"][0]["Origin"];
                                                            $destination = end($trip["FlightSegments"])["Destination"];
                                                            $stops = count($trip["FlightSegments"]) - 1;
                                                            $total_duration = \Carbon\Carbon::createFromFormat('Hi', $trip["Duration"])->format('H\h i\ \m\i\n');
                                                            $connections = [$origin];
                                                            $flight_nos = [];
                                                            $available_seats = $trip["FlightSegments"][0]["SeatsRemaining"];
                                                            foreach($trip["FlightSegments"] as $flight_segment){
                                                                $connections[] = $flight_segment["Destination"];
                                                                $flight_nos[] = $flight_segment["OperatingAirline"]."-".$flight_segment["FlightNumber"];
                                                            }                                                            
                                                        @endphp
                                                        <div class="w-100 border rounded mb-2 p-2" style="line-height: normal;">
                                                            <div class="airline-info mb-2 gap-2">
                                                                <img src="public/storage/airlines/1KMOSR3UqhvH1XoVxpZEpeEXoUypp1m76VYKHbtZ.jpg" class="me-0 airline-img" alt="Flights">
                                                                <div class="flight-details d-flex justify-content-between w-100">
                                                                    <div class="">
                                                                        <b style="font-size:12px;">{{$airline_code}}</b>
                                                                        <p class="m-0" style="font-size:12px;">{{ implode(',', $flight_nos) }}</p>
                                                                    </div>
                                                                    <div class="">
                                                                        <p class="m-0" style="font-size:12px;">{{$trip["FlightSegments"][0]['FlightClass']}}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="destination-header justify-content-between align-items-center w-100">
                                                                <div class="text-center" style="max-width:40%;">
                                                                    <b class="location text-center m-0">{{ $departure_time }}</b>
                                                                    <span class="location m-0">{{ $origin }}</span>
                                                                    <span class="location m-0" style="font-size: 12px">{{ $departure_date }}</span>
                                                                    <!--<i class="fas fa-plane-departure"></i> -->
                                                                </div>
                                                                <div class="text-center" style="font-size:10px; line-height:normal;">
                                                                    <small class="text-center d-block">
                                                                        {{ $total_duration }} |
                                                                        @if($stops)
                                                                            @if($stops == 1)
                                                                                {{ $stops." Stop" }}
                                                                            @else
                                                                                {{ $stops." Stops" }}
                                                                            @endif
                                                                        @else
                                                                            Non Stop
                                                                        @endif
                                                                    </small>
                                                                    <hr class="bg-primary my-1">
                                                                    <small class="mb-0">{{ implode('-', $connections) }}</small>
                                                                    <small class="text-primary d-block"><i class="fas fa-couch"></i> {{ $available_seats }}</small>
                                                                </div>
                                                                <div class="text-center" style="max-width:40%;">
                                                                    <b class="location text-center m-0">{{ $arrival_time }}</b>
                                                                    <span class="location m-0">{{ $destination }} </span>
                                                                    <span class="location m-0" style="font-size: 12px">{{ $arrival_date }}</span>
                                                                    <!--<i class="fas fa-plane-arrival"></i>-->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
        
                                                <!--<ul class="blog-meta m-5 justify-content-between" style="font-size:12px; border-top:1px solid #e9e9e9;">
                                                    @if($stops)
                                                        @if($stops == 1)
                                                            <li class="text-warning">{{ $stops." Stop" }} </li>
                                                        @else
                                                            <li class="text-warning">{{ $stops." Stops" }} </li>
                                                        @endif
                                                    @else
                                                        <li class="text-success"> Non Stop </li>
                                                    @endif
                                                    
                                                    <li><i class="fas fa-suitcase-rolling"></i> CheckIn: {{ $checkin_baggage }} | Cabin: {{ $cabin_baggage }}</li>
                                                </ul>-->
                                                <div class="destination-footer mt-0 p-0 border-0">
                                                    <span class="price"><span>{{ $price }} BHD</span>&nbsp;</span>
                                                    <button  class="theme-btn style-two style-three" onclick="flightValidate(this)" data-fsc="{{$fsc}}"> <!--href="{{url('book-flight')}}"-->
                                                        <span data-hover="Book Now">Book Now</span>
                                                        <i class="fal fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                                <div>
                                                    <div class="accordion-one flight-detail-accordion" id="flight-detail-accordion-{{$key}}">
                                                        <div class="accordion-item m-0 border-0">
                                                            <button class="accordion-button collapsed w-100" data-bs-toggle="collapse" data-bs-target="#flight-detail-{{$key}}">
                                                                Flight Details
                                                            </button>
                                                            <div id="flight-detail-{{$key}}" class="accordion-collapse collapse" data-bs-parent="#flight-detail-accordion-{{$key}}">
                                                                <div class="accordion-body p-3">
                                                                    <div class="container p-0">
                                                                        <div class="row justify-content-center">
                                                                            <div class="col-lg-12">
                                                                                <div class="section-title text-center counter-text-wrap">
                                                                                    <ul class="nav nav-tabs destinations-nav style-two mb-20" role="tablist">
                                                                                        <li class="nav-item active" role="presentation">
                                                                                            <button class="active" id="flight-info-{{$key}}-tab" data-bs-toggle="tab" data-bs-target="#flight-info-{{$key}}" type="button" role="tab" aria-controls="flight-info-{{$key}}" aria-selected="true">Flight Info</button>
                                                                                        </li>
                                                                                        <li class="nav-item" role="presentation">
                                                                                            <button class="" id="fare-info-{{$key}}-tab" data-bs-toggle="tab" data-bs-target="#fare-info-{{$key}}" type="button" role="tab" aria-controls="fare-info-{{$key}}" aria-selected="false">Fare Details</button>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="tab-content">
                                                                            <div class="tab-pane fade show active" id="flight-info-{{$key}}" role="tabpanel" aria-labelledby="flight-info-{{$key}}-tab">
                                                                                <div class="content p-2">
                                                                                    @foreach($flight_fare["Trips"] as $flighttrip)
                                                                                        <h6 class="h6">{{$flighttrip["FlightSegments"][0]["Origin"]}} <i class="fas fa-plane-departure"></i> {{end($flighttrip["FlightSegments"])["Destination"]}}</h6>
                                                                                        @foreach($flighttrip["FlightSegments"] as $flightSegment)
                                                                                            <div class="w-100 border rounded mb-2 p-2" style="line-height: normal;">
                                                                                                <div class="airline-info mb-2 gap-2">
                                                                                                    <img src="public/storage/airlines/1KMOSR3UqhvH1XoVxpZEpeEXoUypp1m76VYKHbtZ.jpg" class="me-0 airline-img" alt="Flights">
                                                                                                    <div class="flight-details d-flex justify-content-between w-100">
                                                                                                        <div class="">
                                                                                                            <b style="font-size:12px;">{{$flightSegment['OperatingAirline']}}</b>
                                                                                                            <p class="m-0" style="font-size:12px;">{{ $flightSegment['OperatingAirline'] }} - {{ $flightSegment['FlightNumber'] }}</p>
                                                                                                        </div>
                                                                                                        <div class="">
                                                                                                            <p class="m-0" style="font-size:12px;">{{ $flightSegment['FlightClass'] }}</p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="destination-header justify-content-between align-items-center w-100">
                                                                                                    <div class="text-center" style="max-width:40%;">
                                                                                                        <b class="location text-center m-0">{{ \Carbon\Carbon::createFromFormat('Hi', $flightSegment['DepartureTime'])->format('H:i') }}</b>
                                                                                                        <span class="location m-0">{{ $flightSegment['Origin'] }}</span>
                                                                                                        <span class="location m-0" style="font-size: 12px">{{ \Carbon\Carbon::createFromFormat('dmy', $flightSegment['DepartureDate'])->format('d M Y') }}</span>
                                                                                                        @if($flightSegment['TerminalInfo']['FromTerminal'])
                                                                                                            <p class="m-0" style="font-size:12px;"> Terminal : {{ $flightSegment['TerminalInfo']['FromTerminal'] }}</p>
                                                                                                        @endif
                                                                                                        <!--<i class="fas fa-plane-departure"></i> -->
                                                                                                    </div>
                                                                                                    <div class="text-center" style="font-size:10px; line-height:normal;">
                                                                                                        <small class="text-center d-block">
                                                                                                            {{ \Carbon\Carbon::createFromFormat('Hi', $flightSegment['Duration'])->format('H\h i\ \m\i\n') }} 
                                                                                                        </small>
                                                                                                        <hr class="bg-primary my-1">
                                                                                                        <small class="text-primary d-block"><i class="fas fa-couch"></i> {{ $flightSegment['SeatsRemaining'] }}</small>
                                                                                                        <p class="m-0" style="font-size:12px;"> Cabin <i class="fas fa-suitcase-rolling"></i> : {{ $flightSegment['BaggageInfo']['CabinBaggageDetail'] ? $flightSegment['BaggageInfo']['CabinBaggageDetail'] : "0 Kg"}}</p>
                                                                                                        <p class="m-0" style="font-size:12px;"> Checkin <i class="fas fa-suitcase-rolling"></i> : {{ $flightSegment['BaggageInfo']['QuantityAllowed'] != "00" ? $flightSegment['BaggageInfo']['QuantityAllowed']. " Kg": "0 Kg"}}</p>
                                                                                                    </div>
                                                                                                    <div class="text-center" style="max-width:40%;">
                                                                                                        <b class="location text-center m-0">{{ \Carbon\Carbon::createFromFormat('Hi', $flightSegment['ArrivalTime'])->format('H:i') }}</b>
                                                                                                        <span class="location m-0">{{ $flightSegment['Destination'] }} </span>
                                                                                                        <span class="location m-0" style="font-size: 12px">{{ \Carbon\Carbon::createFromFormat('dmy', $flightSegment['ArrivalDate'])->format('d M Y') }}</span>
                                                                                                        @if($flightSegment['TerminalInfo']['ToTerminal'])
                                                                                                            <p class="m-0" style="font-size:12px;">  Terminal :  {{ $flightSegment['TerminalInfo']['ToTerminal'] }}</p>
                                                                                                        @endif
                                                                                                        <!--<i class="fas fa-plane-arrival"></i>-->
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        @endforeach
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                            <div class="tab-pane fade" id="fare-info-{{$key}}" role="tabpanel" aria-labelledby="fare-info-{{$key}}-tab">
                                                                                <div class="content d-flex justify-content-center p-2">
                                                                                    <table class="w-auto border rounded mb-2 p-2 fare-details-table" style="line-height: normal;">
                                                                                        @if($adults)
                                                                                            <tr>
                                                                                                <th>Adults x {{$adults}}</th>
                                                                                                <td>{{$flight_fare["PriceSummary"]["AdultBaseFare"] * $adults}} BHD</td>
                                                                                            </tr>
                                                                                        @endif
                                                                                        @if($childs)
                                                                                            <tr>
                                                                                                <th>Childs x {{$childs}}</th>
                                                                                                <td>{{$flight_fare["PriceSummary"]["ChildBaseFare"] * $childs}} BHD</td>
                                                                                            </tr>
                                                                                        @endif
                                                                                        @if($infants)
                                                                                            <tr>
                                                                                                <th>Infants x {{$infants}}</th>
                                                                                                <td>{{$flight_fare["PriceSummary"]["InfantBaseFare"] * $infants}} BHD</td>
                                                                                            </tr>
                                                                                        @endif
                                                                                        <tr>
                                                                                            <th>Total Taxes</th>
                                                                                            <td>{{ ($flight_fare["PriceSummary"]["AdultTaxes"] * $adults) + ($flight_fare["PriceSummary"]["ChildTaxes"] * $childs) + ($flight_fare["PriceSummary"]["InfantTaxes"] * $infants) }} BHD</td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th>Total (Fee + Surcharge)</th>
                                                                                            <td>{{ $price }} BHD</td>
                                                                                        </tr>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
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
                            @endif
                    
                        </div>
                    </div>
                </div>
            </section>
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        <script>
            function flightValidate(elm){
                const fsc = elm.getAttribute('data-fsc');
                
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            
                $.ajax({
                    url: '{{ route("flight.reValidate") }}',
                    type: 'POST',
                    data: {
                        fsc: fsc
                    },
                    beforeSend: function() {
                        $(elm).html(`
                            <span data-hover="Validating">Validating</span>
                            <i class="fal fa-spinner-third fa-spin"></i>
                        `);
                    },
               success: function (response) {
                console.log("Revalidate Response:", response);
                if (response.ReturnStatus && response.Response?.FSC) {
                    const newFSC = response.Response.FSC;
                    window.location.href = `/book-flight?fsc=${newFSC}`;
                } else {
                    alert('Revalidation failed or expired. Please try again.');
                }},
                          error: function(xhr) {
                        console.error("Error:", xhr.responseText);
                    },
                    complete: function() {
                        $(elm).html(`
                            <span data-hover="Book Now">Book Now</span>
                            <i class="fal fa-arrow-right"></i>
                        `);
           }
                });
    
            }
        </script>
        
    </body>
</html>