@extends('layouts.dashboard')
@section('content')
  <div class="row">
        <div class="col-xl-12">
            <div class="dashboard-box">
                <div class="headline">
                    <h3>General Information</h3>
                    {{ session('success') }}
                </div>
                <form action="/employer/upload/details" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="content with-padding padding-bottom-10">
                        <div class="row">
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Email</h5>
                                    <input type="text" name="Email" class="utf-with-border"
                                        placeholder="abc@gmail.com">
                                    @error('requirement')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Industry</h5>
                                    <input type="text" class="utf-with-border" name="industry" placeholder="Industry">
                                    @error('industry')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Website</h5>
                                    <input type="text" name="website" class="utf-with-border"
                                        placeholder=" website">
                                    @error('website')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Company Name</h5>
                                    <input type="text" class="utf-with-border" placeholder="company name" name="company_name">
                                    @error('company_name')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>location</h5>
                                    <input type="text" name="location" class="utf-with-border" placeholder="location">
                                    @error('location')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                                 <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Select Logo</h5>
                                    <input type="file" name="logo" class="utf-with-border" placeholder="logo">
                                    @error('logo')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
  
                        </div>
                    </div>
                            <div class="col-xl-12 col-md-12 col-sm-12">
                               
                                <div class="col-xl-12 col-md-12 col-sm-12">
                                    <div class="utf-submit-field">
                                        <h5>Employer Description</h5>
                                        <textarea cols="20" rows="2" name="about" class="utf-with-border"
                                            placeholder="Job Description..."></textarea>
                                        @error('about')
                                            <label class="pt-0 text-red">
                                                {{ $message }}
                                            </label>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                        {{-- </div> --}}
                        <div class="utf-centered-button">
                            <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
                            type="submit"> Save<i class="icon-feather-chevron-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection