
<!DOCTYPE html>
<html lang="en">


@include('userpanel.head')

<body>
    <div class="page-wrapper">
    
        @include('home.header')
        
        <div class="mt-7 login-section row justify-content-center align-items-center">
            <div class="col-md-7">
                <div class="tf-container">
                    <form class="tf-form" action="{{ route('login') }}" method="POST">
                        @csrf
                        <h1 class="text-center">Login</h1>
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-8">
                                <div class="group-input">
                                    <label>Email</label>
                                    <!--<input type="text" placeholder="Example@gmail">-->
                                    <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="group-input auth-pass-input last">
                                    <label>Password</label>
                                    <!--<input type="password" class="password-input" placeholder="Password">-->
                                    
                                    <input id="password" type="password" class="password-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                    <a class="icon-eye password-addon" id="password-addon"></a>
                                    
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="row mb-3 mt-3">
                                    <div class="col-md-6 col-6">
                                        <div class="form-check">
                                            <input class="" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} checked>
            
                                            <label class="form-check-label" for="remember">
                                                Stay logged in
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-end col-6">
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}" class="auth-forgot-password text-right">Forgot Password?</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <button type="submit" class="tf-btn accent large">Log In</button>
                            </div>
                        </div> 
                    </form>
                    <div class="auth-line">Or</div>
                    <div class="row justify-content-center align-items-center">
                        <div class="col-md-6">
                           <!-- <ul class="bottom socials-login mb-4">
                                <li><a href=""><img src="userpanel/images/icon-socials/google.png" alt="image">Continue with Google</a></li>
                            </ul>-->
                            <p class="mb-9 fw-3 text-center ">No Account Yet? <a href="{{ route('register') }}" class="auth-link-rg" >Sign up</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @include('home.footer') 
        
    </div>
    
    @include('userpanel.scripts')
</body>
</html>
