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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Flight Booking</h2>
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
                        <div class="col-lg-8">
                            <div class="row justify-content-center">
                                <div class="col-md-12">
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
                                                    <b style="font-size:12px;" class="text-danger"><i class="fas fa-exclamation-circle"></i> {{$group_ticket->refund_type}}</b>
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
                                                <li class="text-success"><i class="fas fa-flag"></i> {{$group_ticket->stops}}</li>
                                                <li><i class="fas fa-suitcase-rolling"></i> {{$group_ticket->baggage}}</li>
                                            </ul>
                                            <div class="destination-footer mt-0">
                                                <span>&nbsp;</span>
                                                <span class="price"><span>{{$group_ticket->price}} BHD</span>&nbsp;</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="blog-sidebar tour-sidebar">
                                    <div class="widget widget-booking px-3" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                        <h5 class="widget-title">Passenger Details</h5>
                                        <form action="{{url('flight-booking')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div id="pax-data">
                                                
                                                <div class="accordion-one" id="pax-adults">
                                                    @for($i=1; $i<=$adults; $i++)
                                                        <div class="accordion-item">
                                                            <h5 class="accordion-header">
                                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#adult{{$i}}">
                                                                   Adult {{$i}}
                                                                </button>
                                                            </h5>
                                                            <div id="adult{{$i}}" class="accordion-collapse collapse adults" data-bs-parent="#pax-adults">
                                                                <div class="accordion-body">
                                                                    <div class="">
                                                                        
                                                                        <hr class="mb-25">
                                                                        <div class="row mt-35 align-items-center adult-data">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="adult_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                &nbsp;
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="f_name">First/Given Name</label>
                                                                                    <input type="text" id="f_name" name="adult_f_name[]" class="form-control" placeholder="Given name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="l_name">Last Name</label>
                                                                                    <input type="text" id="l_name" name="adult_l_name[]" class="form-control" placeholder="Last name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="nationality">Nationality</label>
                                                                                    <input type="text" id="nationality" name="adult_nationality[]" class="form-control" placeholder="Nationality" required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Birth</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" class="form-control" name="adult_dob[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_no">Passport Number</label>
                                                                                    <input type="text" id="pp_no" name="adult_pp_no[]" class="form-control" placeholder="Passport No." required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Expiry</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" class="form-control" name="adult_doe[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_doc">Passport (Both Front and  Back pages)</label><br>
                                                                                    <small style="color:#f17800; font-size:12px;"><b>Only PDF! (less than 2MB)</b></small>
                                                                                    <input type="file" id="pp_doc" name="adult_pp_doc[]" class="form-control px-4" accept=".pdf" required onchange="validateDoc(this)">
                                                                                    <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                                </div>
                                                                            </div>
                                                                            <hr class="mb-25 adult-end">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endfor
                                                </div>
                                                
                                                <div class="accordion-one" id="pax-childs">
                                                    @for($i=1; $i<=$childs; $i++)
                                                        <div class="accordion-item" >
                                                            <h5 class="accordion-header">
                                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#child{{$i}}">
                                                                   Child {{$i}}
                                                                </button>
                                                            </h5>
                                                            <div id="child{{$i}}" class="accordion-collapse collapse childs" data-bs-parent="#pax-childs">
                                                                <div class="accordion-body">
                                                                    <div class="">
                                                                        <hr class="mb-25">
                                                                        <div class="row mt-35 align-items-center adult-data">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="child_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                &nbsp;
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="f_name">First/Given Name</label>
                                                                                    <input type="text" id="f_name" name="child_f_name[]" class="form-control" placeholder="Given name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="l_name">Last Name</label>
                                                                                    <input type="text" id="l_name" name="child_l_name[]" class="form-control" placeholder="Last name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="nationality">Nationality</label>
                                                                                    <input type="text" id="nationality" name="child_nationality[]" class="form-control" placeholder="Nationality" required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Birth</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" name="child_dob[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_no">Passport Number</label>
                                                                                    <input type="text" id="pp_no" name="child_pp_no[]" class="form-control" placeholder="Passport No." required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Expiry</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" name="child_doe[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_doc">Passport (Both Front and  Back pages)</label><br>
                                                                                    <small style="color:#f17800; font-size:12px;"><b>Only PDF! (less than 2MB)</b></small>
                                                                                    <input type="file" id="pp_doc" name="child_pp_doc[]" class="form-control px-4" accept=".pdf" required onchange="validateDoc(this)">
                                                                                    <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                                </div>
                                                                            </div>
                                                                            <hr class="mb-25 adult-end">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endfor
                                                </div>
                                                
                                                <div class="accordion-one" id="pax-infants">
                                                    @for($i=1; $i<=$infants; $i++)
                                                        <div class="accordion-item" >
                                                            <h5 class="accordion-header">
                                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#infant{{$i}}">
                                                                   Infant {{$i}}
                                                                </button>
                                                            </h5>
                                                            <div id="infant{{$i}}" class="accordion-collapse collapse childs" data-bs-parent="#pax-infants">
                                                                <div class="accordion-body">
                                                                    <div class="">
                                                                        <hr class="mb-25">
                                                                        <div class="row mt-35 align-items-center adult-data">
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="infant_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                &nbsp;
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="f_name">First/Given Name</label>
                                                                                    <input type="text" id="f_name" name="infant_f_name[]" class="form-control" placeholder="Given name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="l_name">Last Name</label>
                                                                                    <input type="text" id="l_name" name="infant_l_name[]" class="form-control" placeholder="Last name" required data-error="Please enter your Name">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="nationality">Nationality</label>
                                                                                    <input type="text" id="nationality" name="infant_nationality[]" class="form-control" placeholder="Nationality" required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Birth</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" name="infant_dob[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_no">Passport Number</label>
                                                                                    <input type="text" id="pp_no" name="infant_pp_no[]" class="form-control" placeholder="Passport No." required data-error="Please enter Nationality">
                                                                                    <div class="help-block with-errors"></div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label>Date of Expiry</label>
                                                                                    <div class="date mb-25">
                                                                                        <input type="date" name="infant_doe[]">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="col-md-6">
                                                                                <div class="form-group">
                                                                                    <label for="pp_doc">Passport (Both Front and  Back pages)</label><br>
                                                                                    <small style="color:#f17800; font-size:12px;"><b>Only PDF! (less than 2MB)</b></small>
                                                                                    <input type="file" id="pp_doc" name="infant_pp_doc[]" class="form-control px-4" accept=".pdf" required onchange="validateDoc(this)">
                                                                                    <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                                </div>
                                                                            </div>
                                                                            <hr class="mb-25 adult-end">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endfor
                                                </div>
                                            </div>
                                            <input type="hidden" name="groupTicketId" value="{{$group_ticket->id}}" />
                                            <hr class="mb-25">
                                            <div class="row  contact-details">
                                                <h6>Contact Details:</h6>
                                                
                                                <div class="col-md-2 col-3 pe-0">
                                                    <div class="form-group">
                                                        <label for="code">Code</label>
                                                        <select name="country_code" class="form-control" style="padding: 7px";>
                        									    @foreach($sortedCountries as $country)
                                                                    @if(isset($country['idd']['root']))
                                                                        <option value="{{ $country['cca2'] }} {{ $country['idd']['root'] }}{{ isset($country['idd']['suffixes'][0]) ? $country['idd']['suffixes'][0] : '' }}"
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
                                            
                                            <!--<h6>Total: <span class="price">$74</span></h6>-->
                                            <div class="col-md-4">
                                                <button type="submit" class="theme-btn style-two w-100 mt-15 mb-5">
                                                    <span data-hover="Continue">Continue</span>
                                                    <i class="fal fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    
                        </div>
                        
                        <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                            <div class="blog-sidebar tour-sidebar">
                                <div class="widget widget-cta" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="content text-white">
                                        <span class="h6">Explore The World</span>
                                        <h3>Best Tourist Place</h3>
                                        <a href="#" class="theme-btn style-two bgc-secondary">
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
        
            
            @include('home.footer')
            
        </div>
        
        @include('home.scripts')
        
        
        
    </body>
</html>