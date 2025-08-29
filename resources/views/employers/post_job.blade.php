@extends('layouts.dashboard')
@section('content')
  <div class="row">
        <div class="col-xl-12">
            <div class="dashboard-box">
                <div class="headline">
                    <h3>General Information</h3>
                    {{ session('success') }}
                </div>
                <form action="/employer/create/job" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="content with-padding padding-bottom-10">
                        <div class="row">
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Requirements</h5>
                                    <input type="text" name="requirement" class="utf-with-border"
                                        placeholder="Requirements  ">
                                    @error('requirement')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Salary</h5>
                                    <input type="text" class="utf-with-border" name="salary" placeholder="website">
                                    @error('salary')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Application Deadline</h5>
                                    <input type="text" name="deadline" class="utf-with-border"
                                        placeholder="application Deadline">
                                    @error('deadline')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>title</h5>
                                    <input type="text" class="utf-with-border" placeholder="title" name="title">
                                    @error('title')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>location</h5>
                                    <input type="text" name="address" class="utf-with-border" placeholder="location">
                                    @error('address')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                         
                                 
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>status</h5>
                                    <select class="selectpicker utf-with-border" name="status" data-size="7"
                                        title="Select status">
                                        <option>open</option>
                                        <option>closed</option>

                                    </select>
                                    @error('status')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Experience</h5>
                                    <select class="selectpicker utf-with-border" name="experience" data-value="0 To 6 Years"
                                        data-size="7" title="Select Experience">
                                        <option>entry</option>
                                        <option>mid</option>
                                        <option>senior</option>

                                    </select>
                                    @error('experience')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Job Type</h5>
                                    <select class="selectpicker utf-with-border" name="job_type" data-size="7"
                                        title="Select Job Type">
                                        <option>full-time</option>
                                        <option>part-time</option>
                                        <option>contract</option>

                                    </select>
                                    @error('job_type')
                                        <label class="pt-0 text-red">
                                            {{ $message }}
                                        </label>
                                    @enderror
                                </div>
                            </div>
                          
                          
                        </div>
                    </div>


                    {{-- <div class="col-xl-12">
                        <div class="dashboard-box"> --}}
                    
                 
                         

                       
                        
                      
                            <div class="col-xl-12 col-md-12 col-sm-12">
                               
                                <div class="col-xl-12 col-md-12 col-sm-12">
                                    <div class="utf-submit-field">
                                        <h5>Job Description</h5>
                                        <textarea cols="20" rows="2" name="job_description" class="utf-with-border"
                                            placeholder="Job Description..."></textarea>
                                        @error('job_description')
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
                            type="submit">Job Post <i class="icon-feather-chevron-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection