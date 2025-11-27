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
                            <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">Hotel Booking</h2>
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
            
            @php
                $facilities = explode('/',$hotel->facilities);
            @endphp
            
            
            <section class="tour-list-page py-20 rel z-1">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="row justify-content-center">
            
                                <div class="blog-sidebar tour-sidebar">
                                    <div class="widget widget-booking px-3" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                        <div class="widget-title row">
                                            <div class="col-md-6">
                                                <h5>{{$hotel->title}}</h5>
                                                <h6 >{{$hotel->location}}</h6>
                                                <p>{{$hotel->address}}</p>
                                            </div>
                                            <div class="col-md-6">
                                                @php
                                                    $date1 = \Carbon\Carbon::createFromFormat('Y-m-d', $checkIn);
                                                    $date2 = \Carbon\Carbon::createFromFormat('Y-m-d', $checkOut);
                                                @endphp
                                                <b>{{ $date1->diffInDays($date2) }} Nights</b><br>
                                                <b>Check In : <span class="fw-light text-sm">{{ \Carbon\Carbon::parse($checkIn)->format('j M Y')}}</span></b><br>
                                                <b>Check Out : <span class="fw-light text-sm">{{ \Carbon\Carbon::parse($checkOut)->format('j M Y')}}</span></b>
                                                <p></p>
                                            </div>
                                            
                                                <ul class="list-style-one check mt-25">
                                                    <div class="row">
                                                    @foreach($facilities as $facility)
                                                        @if($facility != "")
                                                        <div class="col-md-6 col-6">
                                                            <li style="align-items: baseline;"><i class="far fa-check"></i> {{$facility}}</li>
                                                        </div>
                                                        @endif
                                                    @endforeach
                                                    </div>
                                                </ul>
                                            
                                        </div>
                                        
                                        <form action="{{url('hotel-booking')}}" method="POST" enctype="multipart/form-data">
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
                                                                            <div class="col-md-3">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="adult_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-9">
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
                                                                            <div class="col-md-3">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="child_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-9">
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
                                                                            <div class="col-md-3">
                                                                                <div class="form-group">
                                                                                    <label for="">Gender</label>
                                                                                    <select name="infant_gender[]" class="form-control" required>
                                                                                        <option value="male" selected>Male</option>
                                                                                        <option value="female">Female</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-9">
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
                                            <input type="hidden" name="hotel_id" value="{{$hotel_id}}" />
                                            <input type="hidden" name="check_in" value="{{$checkIn}}" />
                                            <input type="hidden" name="check_out" value="{{$checkOut}}" />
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