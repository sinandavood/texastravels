
<!DOCTYPE html>
<html lang="en">

<head>
    
    <base href="../../public">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <!--<title>Ravelo - Travel & Tour Booking HTML Template</title>-->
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
    
    
    <!-- Mobile Specific Metas -->
    <!--<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, viewport-fit=cover">-->
    <title>Ravelo - Travel & Tour Booking</title>
    <!-- Favicon and Touch Icons  -->
    <!--<link rel="shortcut icon" href="userpanel/images/logo.png" />-->
    <!--<link rel="apple-touch-icon-precomposed" href="userpanel/images/logo.png" />-->
    <!-- Font -->
    <link rel="stylesheet" href="userpanel/fonts/fonts.css" />
    <!-- Icons -->
    <link rel="stylesheet" href="userpanel/fonts/icons-alipay.css">
    <link rel="stylesheet" href="userpanel/styles/bootstrap.css">

    <link rel="stylesheet" type="text/css" href="userpanel/styles/styles.css" />
    <link rel="manifest" href="_manifest.json" data-pwa-version="set_in_manifest_and_pwa_js">
    <!--<link rel="apple-touch-icon" sizes="192x192" href="userpanel/app/icons/icon-192x192.png">-->
        
</head>

<body>
    <div class="page-wrapper">
    
        @include('home.header')
        
        <div class="mt-7 login-section row justify-content-center align-items-center">
            <div class="col-md-7">
                <div class="tf-container">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <form class="tf-form" method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <h1 class="text-center">Reset Password</h1>
                        
                        <input type="hidden" name="token" value="{{ $token }}">
                        
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-8">
                                <div class="group-input">
                                    <label>Email</label>
                                    <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="group-input">
                                    <label>New Password</label>
                                    <input id="password" type="password" class=" @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="group-input auth-pass-input last">
                                    <label for="password-confirm">Confirm Password</label>
                                    <input id="password-confirm" type="password" class="password-input" name="password_confirmation" required autocomplete="new-password">
                                    <a class="icon-eye password-addon" id="password-addon"></a>
                                </div>
                            </div>
                           
                            <div class="col-md-8">
                                <button type="submit" class="tf-btn accent large">Reset Password</button>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
        </div>
        
        @include('home.footer') 
        
    </div>
    
    @include('userpanel.scripts')
</body>
</html>



