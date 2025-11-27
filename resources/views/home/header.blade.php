<head>
<style>
/* Remove underline */
.navigation a,
.navigation a:hover,
.navigation a:focus {
  text-decoration: none !important;
}

/* Remove any pseudo underline effects */
.navigation a::before,
.navigation a::after {
  content: none !important;
  display: none !important;
}

/* Remove Bootstrap's active/click highlight */
.dropdown-item:active,
.dropdown-item:focus {
  background-color: transparent !important;
  color: inherit !important;
  box-shadow: none !important;
  outline: none !important;
}

/* Clean dropdown styling */
.dropdown-menu {
  border: none;
  border-radius: 8px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  padding: 8px 0;
}

/* Hover look inside dropdown */
.dropdown-item:hover {
  background-color: #f4f4f4;
  color: #007bff;
}

/* Fix z-index and positioning */
.dropdown-menu {
  z-index: 1050;
}

/* smooth open/close animation only on mobile */
@media (max-width: 991px) {
  .navbar-collapse {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, opacity 0.3s ease;
    opacity: 0;
  }

  .navbar-collapse.show {
    max-height: 500px;
    opacity: 1;
  }
}

/* Optional smoother dropdown icon transition */
.navbar-toggle .icon-bar {
  transition: all 0.3s ease;
}

/* 🌐 Mobile Sign In / Logout Styling */
@media (max-width: 991px) {
  .mobile-login {
    text-align: center;
    margin-top: 20px;
    animation: fadeInUp 0.4s ease forwards;
  }

  .mobile-login li {
    list-style: none;
  }

  /* --- SIGN IN / UP  --- */
  .mobile-sign-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
   
    color: #fff !important;
    font-weight: 600;
    padding: 10px 25px;
    border-radius: 50px;
    margin: 15px auto;
    width: 80%;
    text-decoration: none;
    text-transform: capitalize;
    border: none;
    transition: background-color 0.3s ease;
  }

  .mobile-sign-btn:hover {
    background-color: #553f8b; /* slightly darker violet on hover */
  }

  /* --- LOGOUT --- */
  .mobile-logout-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    /* exact blue tone */
    color: #fff !important;
    font-weight: 600;
    padding: 10px 25px;
    border-radius: 50px;
    margin: 15px auto 25px;
    width: 80%;
    text-decoration: none;
    text-transform: capitalize;
    border: none;
    transition: background-color 0.3s ease;
  }

  .mobile-logout-btn:hover {
    background-color: #005fd6; /* darker blue on hover */
  }

  /* Icon styling */
  .mobile-login a i {
    margin-left: 8px;
    font-size: 14px;
    transition: transform 0.3s ease;
  }

  .mobile-login a:hover i {
    transform: translateX(4px);
  }

  /* Smooth fade animation */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
}
</style>
</head>

<!-- Preloader -->
<div class="preloader"><div class="custom-loader"></div></div>

<!-- main header -->
<header class="main-header header-one">
  <div class="header-upper bg-white py-30 rpy-0">
    <div class="container-fluid clearfix">
      <div class="header-inner rel d-flex align-items-center">
        <div class="logo-outer">
          <div class="logo" style="width:130px;">
            <a href="/"><img src="https://agentadmin.texastravelsbh.com/assets/images/texas-logo.png" alt="Logo" title="Logo"></a>
          </div>
        </div>

        <div class="nav-outer mx-lg-auto ps-xxl-5 clearfix">
          <nav class="main-menu navbar-expand-lg">
            <div class="navbar-header">
              <div class="mobile-logo" style="width:110px;">
                <a href="/">
                  <img src="https://agentadmin.texastravelsbh.com/assets/images/texas-logo.png" alt="Logo" title="Logo">
                </a>
              </div>

              <!-- Toggle Button -->
              <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
            </div>

            <div class="navbar-collapse collapse clearfix">
              <ul class="navigation clearfix">
                <li><a href="{{url('/')}}">Home</a></li>
                <li><a href="{{url('/visa')}}">Visa</a></li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="flightsDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">Flights</a>
                  <ul class="dropdown-menu" aria-labelledby="flightsDropdown">
                    <li><a class="dropdown-item" href="{{url('/flights')}}">Special Fares</a></li>
                    <li><a class="dropdown-item" href="{{url('/flight-search')}}">Flight Search</a></li>
                  </ul>
                </li>
                <li><a href="{{url('/hotels')}}">Hotels</a></li>
                <li><a href="{{url('/tours')}}">Tours</a></li>
                <li><a href="{{url('/services')}}">Services</a></li>

                <!-- ✅ Mobile Login/Logout -->
                <div class="mobile-login d-lg-none text-center">
                  @guest
                      @if (Route::has('login'))
                          <li>
                              <a href="{{url('/login')}}" class="mobile-sign-btn style-two bgc-primary">
                                  <span data-hover="Sign In / Up">Sign In / Up</span>
                                  <i class="fal fa-arrow-right"></i>
                              </a>
                          </li>
                      @endif
                  @else
                      <li>
                          <a href="#" class="mobile-logout-btn style-two bgc-secondary"
                             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                             <span data-hover="Logout">Logout</span>
                             <i class="fal fa-arrow-right"></i>
                          </a>
                      </li>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                          @csrf
                      </form>
                  @endguest
                </div>
              </ul>
            </div>
          </nav>
        </div>

        <!-- Menu Button -->
        <div class="menu-btns py-10">
          @guest
              @if (Route::has('login'))
                  <a href="{{url('/login')}}" class="theme-btn style-two bgc-primary">
                      <span data-hover="Sign In">Sign In</span>
                      <i class="fal fa-arrow-right"></i>
                  </a>
              @endif
          @else
              <a href="#" class="theme-btn style-two bgc-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <span data-hover="Logout">Logout</span>
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
          @endguest

          <div class="menu-sidebar">
            <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
              <i class="fas fa-headset"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!--Form Back Drop-->
<div class="form-back-drop"></div>

<!-- Hidden Sidebar -->
<section class="hidden-bar">
  <div class="inner-box text-center">
    <div class="cross-icon"><span class="fa fa-times"></span></div>
    <div class="title"><h4>Get Support</h4></div>

    <div class="appointment-form">
      <form method="post" action="{{url('post-message')}}">
        @csrf
        <div class="form-group"><input type="text" name="name" placeholder="Name" required></div>
        <div class="form-group"><input type="email" name="email_id" placeholder="Email Address" required></div>
        <div class="form-group"><input type="text" name="mobile" placeholder="Mobile No. with code" required></div>
        <div class="form-group"><textarea placeholder="Message" rows="5" name="messages"></textarea></div>
        <div class="form-group">
          <button type="submit" class="theme-btn style-two">
            <span data-hover="Submit now">Submit now</span>
            <i class="fal fa-arrow-right"></i>
          </button>
        </div>
      </form>
    </div>

    <div class="social-style-one">
      <a href="#"><i class="fab fa-whatsapp"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-facebook-f"></i></a>
    </div>
  </div>
</section>