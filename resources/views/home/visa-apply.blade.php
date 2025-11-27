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
                                    <li class="breadcrumb-item active">Visa Apply</li>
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
                                            <div class="col-lg-12">
                                                <!--<div class="col-lg-4 col-md-8 col-sm-10 rmt-75">-->
                                                    <div class="blog-sidebar tour-sidebar">
                                                       
                                                        <div class="widget widget-booking" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                                            <div class="feature-authors mb-15 widget-title justify-content-center">
                                                                <img src="public/storage/{{$visa_country->image}}" alt="Author">
                                                                <span style="width:auto; border-radius:12px;" class="px-3">{{$visa_type->title}} - {{$visa_pack->title}}</span>
                                                            </div>

                                                            <small style="color:#f17800; font-size:12px;"><b>Fill your details as per Passport and upload corresponding documents for verification!</b></small>
                                                            
                                                            <form action="{{url('visa-application-submit')}}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="row mt-35">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="f_name">First/Given Name</label>
                                                                            <input type="text" id="f_name" name="f_name" class="form-control" placeholder="Given name" required data-error="Please enter your Name">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="l_name">Last Name</label>
                                                                            <input type="text" id="l_name" name="l_name" class="form-control" placeholder="Last name" required data-error="Please enter your Name">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="nationality">Nationality</label>
                                                                            <input type="text" id="nationality" name="nationality" class="form-control" placeholder="Nationality" required data-error="Please enter Nationality">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Gender</label>
                                                                            <ul class="radio-filter d-flex align-items-center">
                                                                                <li style="width:50%;">
                                                                                    <input class="form-check-input" checked type="radio" name="gender" value="male" id="male">
                                                                                    <label for="male">Male</label>
                                                                                </li>
                                                                                <li style="width:50%;">
                                                                                    <input class="form-check-input" type="radio" name="gender" value="female" id="female">
                                                                                    <label for="female">Female</label>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Date of Birth</label>
                                                                            <div class="date mb-25">
                                                                                <input type="date" name="dob">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <hr class="mb-25">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="pp_no">Passport Number</label>
                                                                            <input type="text" id="pp_no" name="pp_no" class="form-control" placeholder="Passport No." required data-error="Please enter Nationality">
                                                                            <div class="help-block with-errors"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Date of Expiry</label>
                                                                            <div class="date mb-25">
                                                                                <input type="date" name="doe">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="visa_pack_id" value="{{$visa_pack->id}}" >
                                                                    
                                                                    <hr class="mb-25">
                                                                    <h6>Documents:</h6>
                                                                    <small style="color:#f17800; font-size:12px;"><b>Only PDF!(less than 2MB)</b></small>
                                                                    <small style="color:#f17800; font-size:12px;">Documents should be clear enough otherwise application might get rejected</small>
                                                                    
                                                                    @if($visa_pack->form_type == "form1")
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="pp_doc">Passport (Both Front and  Back pages)</label>
                                                                                <input type="file" id="pp_doc" name="pp_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                    @elseif($visa_pack->form_type == "form2")
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="pp_doc">Passport (Both Front and  Back pages)</label>
                                                                                <input type="file" id="pp_doc" name="pp_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="photo_doc">Passport size photo</label>
                                                                                <input type="file" id="photo_doc" name="photo_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                    @elseif($visa_pack->form_type == "form3")
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="pp_doc">Passport (Both Front and  Back pages)</label>
                                                                                <input type="file" id="pp_doc" name="pp_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="bank_doc">Bank Statement</label>
                                                                                <input type="file" id="bank_doc" name="bank_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                        @elseif($visa_pack->form_type == "form4")
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="pp_doc">Passport (Both Front and  Back pages)</label>
                                                                                <input type="file" id="pp_doc" name="pp_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="photo_doc">Passport size photo</label>
                                                                                <input type="file" id="photo_doc" name="photo_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="bank_doc">Bank Statement</label>
                                                                                <input type="file" id="bank_doc" name="bank_doc" class="form-control" accept=".pdf" required onchange="validateDoc(this)">
                                                                                <div class="help-block with-errors text-danger" style="font-size:12px;"></div>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                    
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
                                                                            <span data-hover="Continue">Continue</span>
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