@extends('layouts.guest')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-xl-6 offset-xl-3">
                <div class="utf-login-register-page-aera margin-bottom-50">
                    <div class="utf-welcome-text-item">
                        <h3>Create Your New Account!</h3>
                        <span>Don't Have an Account? <a href="/user/login">Log In!</a></span>
                    </div>
                    {{-- <div class="utf-account-type">
            <div>
              <input type="radio" name="utf-account-type-radio" id="freelancer-radio" class="utf-account-type-radio" checked/>
              <label for="freelancer-radio" title="Employer" data-tippy-placement="top" class="utf-ripple-effect-dark"><i class="icon-material-outline-business-center"></i> Employer</label>
            </div>
            <div>
              <input type="radio" name="utf-account-type-radio" id="employer-radio" class="utf-account-type-radio"/>
              <label for="employer-radio" title="Candidate" data-tippy-placement="top" class="utf-ripple-effect-dark"><i class="icon-material-outline-account-circle"></i> Candidate</label>
            </div>
          </div> --}}

                    <form method="post" action="/user/register" enctype="multipart/form-data">
                        @csrf
                        <div class="utf-no-border">
                            <input type="text" class="utf-with-border" name="name" id="name-register"
                                placeholder="User Name" />
                            @error('name')
                                <label class="pt-0 text-danger">
                                    {{ $message }}
                                </label>
                            @enderror
                        </div>
                        <div class="utf-no-border">
                            <input type="text" class="utf-with-border" name="email" id="emailaddress-register"
                                placeholder="Email Address" />
                            @error('email')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                        </div>
                        <div class="utf-no-border margin-bottom-18">
                            <select class="selectpicker utf-with-border" data-size="5" title="Select role" name="role">
                                <option>job_seeker</option>
                                <option>employer</option>

                            </select>
                            @error('role')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                        </div>
                        <div class="utf-no-border">
                            <input type="password" class="utf-with-border" name="password" id="password-register"
                                placeholder="Password" />
                            @error('password')
                                <label class="text-danger">
                                    {{ $message }}
                                </label>
                            @enderror
                        </div>
                        <div class="utf-no-border">
                            <input type="file" class="utf-with-border" name="image" id=""
                                placeholder="Chose file" />
                            @error('image')
                                <label class="pt-0 text-danger">
                                    {{ $message }}
                                </label>
                            @enderror
                        </div>
                        <div class="checkbox margin-top-10">
                            <input type="checkbox" id="two-step0">
                            <label for="two-step0"><span class="checkbox-icon"></span> I Have Read and Agree to the <a
                                    href="#">Terms &amp; Conditions</a></label>
                        </div>
                        <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
                            type="submit">Create An Account <i class="icon-feather-chevron-right"></i></button>

                    </form>
                </div>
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
