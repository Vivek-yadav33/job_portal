@extends('layouts.dashboard')
@section('content')
    <div class="row">
        <form class="col-xl-6" action="{{url('/employer/profile/updates')}}" method="post" enctype="multipart/form-data" >
          @csrf
            <div class="dashboard-box margin-top-0 margin-bottom-30">
                <div class="headline">
                    <h3>My Profile Details</h3>
                    <h3>{{session('success')}}</h3>
                </div>
                <div class="content with-padding padding-bottom-0">
                    <div class="row">
                        <div class="col">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="row">
                                        <div class="col-xl-5 col-md-3 col-sm-4">
                                            <div class="utf-avatar-wrapper" data-tippy-placement="top"
                                                title="Change Profile Picture">
                                                <img class="profile-pic"
                                                    src="{{ asset('/storage/'.$user->profile_image_path) }}"
                                                    alt="profile" height="400px" width="300" />
                                                <div class="upload-button"></div>
                                                <input class="file-upload" type="file" name='image' value="{{ $user->profile_image_path }}" accept="image/*" />
                                            </div>
                                        </div>
                                        <div class="col-xl-7 col-md-9 col-sm-8">
                                            <div class="utf-submit-field">
                                                    {{-- {{ $user->profile_image_path }} --}}
                                                <h5>Account Type</h5>
                                                <div class="utf-account-type">
                                                    <div>
                                                        <input type="radio" name="utf-account-type-radio"
                                                            id="freelancer-radio" class="utf-account-type-radio" checked />
                                                        <label for="freelancer-radio" title="Employer"
                                                            data-tippy-placement="top" class="utf-ripple-effect-dark"><i
                                                                class="icon-material-outline-business-center"></i>
                                                            Employer</label>
                                                    </div>
                                               
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Your Name</h5>
                                        <input type="text" value="{{ $user->name }}" name="name"  class="utf-with-border" value="John Williams">
                                         @error('name')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Website</h5>
                                        <input type="text" name="website" value="{{ $employer?->website ?? '' }}" class="utf-with-border" >
                                         @error('website')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                     <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Employer Email Address</h5>
                                        <input type="email" name="email" value="{{ $employer?->email ?? '' }}" class="utf-with-border" >
                                         @error('email')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5> User Email Address</h5>
                                        <input type="email" name="user_email" value="{{ $user?->email ?? '' }}" class="utf-with-border" value="demo@example.com">
                                         @error('user_email')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                     <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Location</h5>
                                        <input type="text" name="location" value="{{ $employer?->location ?? '' }}" class="utf-with-border" >
                                         @error('location')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                     <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Industry</h5>
                                        <input type="text" name="industry" value="{{ $employer?->industry ?? '' }}" class="utf-with-border" >
                                         @error('industry')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                     <div class="col-xl-12 col-md-6 col-sm-6">
                                    <div class="utf-submit-field">
                                        <h5>Company Name</h5>
                                        <input type="text" name="company_name" value="{{ $employer?->company_name ?? '' }}" class="utf-with-border" >
                                         @error('company_name')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 col-md-12 col-sm-12">
                                    <div class="utf-submit-field">
                                        <h5>Notes</h5>
                                        <textarea name="about" class="utf-with-border" cols="20" rows="3">{{$employer?->description ?? ''}}</textarea>
                                         @error('about')
                                <label class="pt-0 text-red">
                                    {{ $message }}
                                </label>
                            @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                </div>
                <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
                            type="submit">Save Changes <i class="icon-feather-chevron-right"></i></button>

            </div>
        </form>

        <form action="/update/password" method="post" class="col-xl-6">
          @csrf
            <div id="test1" class="dashboard-box margin-top-0">
                <div class="headline">
                    @session('success')
                    @endsession
                    <h3>Change Password</h3>
                </div>
                <div class="content with-padding">
                    <div class="row">
                        <div class="col-xl-12 col-md-6 col-sm-6">
                            <div class="utf-submit-field">
                                <h5>Current Password</h5>
                                <input type="password" name="current_password" value="" class="utf-with-border" title="Current Password"
                                    data-tippy-placement="top" placeholder="********">
                                @error('current_password')
                                    <label class="pt-0 text-red">
                                        {{ $message }}
                                    </label>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-6 col-sm-6">
                            <div class="utf-submit-field">
                                <h5>New Password</h5>
                                <input type="password" class="utf-with-border"
                                    title="The password must be at least 8 characters" data-tippy-placement="top"
                                    placeholder="********" name="password">
                                @error('password')
                                    <label class="pt-0 text-red">
                                        {{ $message }}
                                    </label>
                                @enderror
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-6 col-sm-6">
                            <div class="utf-submit-field">
                                <h5>Confirm New Password</h5>
                                <input type="password" class="utf-with-border" name="password_confirmation"
                                    title="The password must be at least 8 characters" data-tippy-placement="top"
                                    placeholder="********">
                                @error('password_confirmation')
                                    <label class="pt-0 text-red">
                                        {{ $message }}
                                    </label>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                 <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
                            type="submit">Save Changes <i class="icon-feather-chevron-right"></i></button>

            </div>
        </form>
    </div>

    <!-- Footer -->
@endsection
