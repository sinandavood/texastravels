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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Tour Packages</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                                    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                                    <li class="breadcrumb-item active">Tours</li>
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
            
            <!--<div class="destination-active">
                @foreach($tour_countries as $country)
                    <div class="destination-item style-two" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" style="width:220px;">
                        <div class="image" style="height:120px; width:120px;">
                            <img src="public/storage/{{$country->image}}" alt="Destination" style="height:100%; width:100%;">
                        </div>
                        <div class="content">
                            <h6><a href="#">{{$country->country}}</a></h6>
                            <span class="">258 tours</span>
                        </div>
                    </div>
                @endforeach
            </div>-->
            
            
            
            
            <section class="tour-grid-page py-100 rel z-2">
                <div class="container">
                    <div class="shop-shorter rel z-3 mb-20">
                        <select>
                            <option value="default" selected="">Filter by Price</option>
                            <option value="$10-$100">$10-$100</option>
                            <option value="$101-$200">$101-$200</option>
                            <option value="$201-$300">$201-$300</option>
                            <option value="$301-$400">$301-$400</option>
                            <option value="$401-$500">$401-$500</option>
                        </select>
                        <select>
                            <option value="default" selected="">By Reviews</option>
                            <option value="1-star">1 Star</option>
                            <option value="2-star">2 Star</option>
                            <option value="3-star">3 Star</option>
                            <option value="4-star">4 Star</option>
                            <option value="5-star">5 Star</option>
                        </select>
                        <select>
                            <option value="default" selected="">By Language</option>
                            <option value="english">English</option>
                            <option value="bangla">Bangla</option>
                        </select>
                        <select class="me-xl-auto">
                            <option value="default" selected="">By Durations</option>
                            <option value="10-100hr">10-100hr</option>
                            <option value="101-200hr">101-200hr</option>
                            <option value="201-300hr">201-300hr</option>
                            <option value="301-400hr">301-400hr</option>
                            <option value="401-500hr">401-500hr</option>
                        </select>
                        <select>
                            <option value="default" selected="">Short By</option>
                            <option value="new">Newness</option>
                            <option value="old">Oldest</option>
                            <option value="hight-to-low">High To Low</option>
                            <option value="low-to-high">Low To High</option>
                        </select>
                    </div>
                    <hr class="mb-50">
                    <div class="row">
                        @foreach($tours as $tour)
                        <div class="col-xl-4 col-md-6">
                            <div class="destination-item tour-grid style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <div class="image">
                                    <img src="public/storage/{{$tour->image}}" alt="Tour List">
                                </div>
                                <div class="content">
                                    <div class="destination-header">
                                        <span class="location"><i class="fal fa-map-marker-alt"></i> {{$tour->location}}</span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                    <h5><a href="{{url('tour-details',$tour->tour_id)}}">{{$tour->title}}</a></h5>
                                    @php
                                        $activities = explode('/',$tour->activities);
                                    @endphp
                                    <p>
                                        @foreach($activities as $activity)
                                            @if($activity != "")
                                                {{$activity}} |
                                            @endif
                                        @endforeach
                                    </p>
                                    <ul class="blog-meta">
                                        <li><i class="far fa-clock"></i> {{$tour->days}} Days</li>
                                        <li><i class="far fa-calendar"></i> {{ \Carbon\Carbon::parse($tour->start_date)->format('j M Y') }}</li>
                                    </ul>
                                    <div class="destination-footer">
                                        <span class="price"><span>{{$tour->price}} BHD</span>/Adult</span>
                                        <a href="{{url('tour-details',$tour->tour_id)}}" class="theme-btn style-two style-three">
                                            <span data-hover="Book Now">Book Now</span>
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
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
    </body>
</html>