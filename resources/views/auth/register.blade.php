<!DOCTYPE html>
<html lang="en">
@include('userpanel.head')
<body>
    <div class="page-wrapper">
    
      @include('home.header')
        
        
        <div class="mt-3 register-section login-section row justify-content-center align-items-center">
            <div class="col-md-7">
                <div class="tf-container">
                    <form class="tf-form" action="{{ route('register') }}" method="POST">
                        @csrf
                        <h1 class="text-center">Register</h1>
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-8">
                                <div class="group-input">
                            <label for="name">Name</label>
                            <input id="name" type="text" class=" @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                            </div>
                            <div class="col-md-8">
                                <div class="group-input">
                            <label for="email">Email</label>
                            <input id="email" type="email" class=" @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                            </div>
                            <!--
                            <div class="col-md-8">
                                <div class="group-input">
                                    <label for="mobile">Phone Number</label>
                                    <input type="text"  name="mobile" value="123 4567 890" required>
                                </div>
                            </div>
                            -->
                            <div class="col-md-8">
                                <div class="group-input">
                                    <label for="password">Password</label>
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
                                <div class="group-cb mt-5">
                                    
                                    <input type="checkbox" checked class="tf-checkbox">
                                    <label class="fw_3">I agree to <a>Terms and condition</a> </label> 
                                </div>
                            </div>
                            <div class="col-md-8">
                                <button type="submit" class="tf-btn accent large">Create An Account</button>
                            </div>
                        </div>
                    </form>
                    <div class="auth-line">Or</div>
                    <div class="row justify-content-center align-items-center">
                        <div class="col-md-6">
                            <!--<ul class="bottom socials-login mb-4">
                                <li><a href=""><img src="userpanel/images/icon-socials/google.png" alt="image">Continue with Google</a></li>
                            </ul>-->
                            <p class="mb-9 fw-3 text-center ">Already have a Account? <a href="{{ route('login') }}" class="auth-link-rg" >Sign In</a></p>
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

