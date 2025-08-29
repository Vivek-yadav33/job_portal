@extends('layouts.guest')
@section('content')
    <!-- Login -->
    <div class="row">
        <div class="col-xl-6 offset-xl-3">
            <div class="utf-login-register-page-aera margin-bottom-50">
                <div class="utf-welcome-text-item">
                    <h3>Welcome Back Sign in to Continue</h3>
                    <span>Don't Have an Account? <a href="{{ route('register.candidate') }}">Sign Up!</a></span>
                </div>
                <form method="post" id="login-form" action="/user/login">
                    @csrf
                    <div class="utf-no-border">
                        {{ session('success') }}

                        <input type="text" class="utf-with-border" name="email" id="emailaddress"
                            placeholder="Email Address" required />
                        @error('email')
                            <label class="pt-0 text-danger">
                                {{ $message }}
                            </label>
                        @enderror
                    </div>
                    <div class="utf-no-border">
                        <input type="password" class="utf-with-border" name="password" id="password" placeholder="Password"
                            required />
                        @error('password')
                            <label class="pt-0 text-danger">
                                {{ $message }}
                            </label>
                        @enderror
                    </div>
                    <div class="checkbox margin-top-10">
                        <input type="checkbox" id="two-step">
                        <label for="two-step"><span class="checkbox-icon"></span> Remember Me</label>
                    </div>
                    <a href="forgot-password.html" class="forgot-password">Forgot Password?</a>
                </form>
                <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10" type="submit"
                    form="login-form">Log In <i class="icon-feather-chevron-right"></i></button>
                {{-- <div class="utf-social-login-separator-item"><span>Or Login in With</span></div>
          <div class="utf-social-login-buttons-block">
            <button class="facebook-login ripple-effect"><i class="icon-brand-facebook-f"></i> Facebook</button>
			<button class="google-login ripple-effect"><i class="icon-brand-google"></i> Google+</button>
			<button class="twitter-login ripple-effect"><i class="icon-brand-twitter"></i> Twitter</button>
          </div> --}}
            </div>
        </div>
    </div>

    <!-- Register -->
    {{-- <div class="utf-popup-tab-content-item" id="register">
            <div class="utf-welcome-text-item">
                <h3>Create your Account!</h3>
                <span>Don't Have an Account? <a href="#" class="register-tab">Sign Up!</a></span>
            </div>
            <form method="post" id="utf-register-account-form">
                @csrf
                <div class="utf-no-border">
                    <input type="text" class="utf-with-border" name="name" id="name" placeholder="User Name"
                        required />
                </div>
                <div class="utf-no-border">
                    <input type="text" class="utf-with-border" name="email" id="emailaddress-register"
                        placeholder="Email Address" required />
                </div>
                <div class="utf-no-border margin-bottom-20">
                    <select class="selectpicker utf-with-border" data-size="5" title="Select role" name="role">
                        <option>Job Seeker</option>
                        <option>Employer</option>
                        <option>Admin</option>

                    </select>
                </div>
                <div class="utf-no-border" title="Should be at least 8 characters long" data-tippy-placement="bottom">
                    <input type="password" class="utf-with-border" name="password" id="password-register"
                        placeholder="Password" required />
                </div>
                <div class="utf-no-border">
                    <input type="file" class="utf-with-border" name="image" id="" required />
                </div>
                <div class="checkbox margin-top-0">
                    <input type="checkbox" id="two-step0">
                    <label for="two-step0"><span class="checkbox-icon"></span> I Have Read and Agree to the <a
                            href="#">Terms &amp; Conditions</a></label>
                </div>
            </form>
            <button class="margin-top-10 button full-width utf-button-sliding-icon ripple-effect" type="submit"
                form="utf-register-account-form">Register <i class="icon-feather-chevron-right"></i></button>
        </div> --}}
@endsection
