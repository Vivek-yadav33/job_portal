@extends('layouts.dashboard')
@section('content')
        <div class="row">
            <div class="col-xl-12">
                <div class="dashboard-box">
                    <div class="headline">
                        <h3>Update Information</h3>
                    </div>
                    <form class="content with-padding padding-bottom-10" method="post" action="{{ url('/job_seeker/update/') }}" enctype="multipart/form-data">
                      @csrf
                        <div class="row">
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Phone Number</h5>
                                    <input type="text" class="utf-with-border" name="phone_number" value="{{ $seeker->phone ??''}}" placeholder="Phone Number">
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="utf-submit-field">
                                    <h5>Experience</h5>
                                    <input type="text" name="experience" class="utf-with-border" value="{{ $seeker->experience ??''}}" placeholder="Experience">
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                              <h5>Address</h5>
                                <textarea name="address">{{ $seeker->address??"" }}
                                </textarea>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                               <h5>Education</h5>
                               <textarea name="education" id="">{{$seeker->education??''}}</textarea>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12">
                                <div class="utf-submit-field">
                                    <h5>Job Skills <i class="help-icon" data-tippy-placement="top"
                                            title="Maximum of 6 Skills"></i></h5>
                                    <div class="keywords-container">
                                        <div class="keyword-input-container">
                                            <input type="text" name="skills" value="{{ $seeker->skills ??''}}" class="keyword-input utf-with-border"
                                                placeholder="CSS, Photoshop, Js, Bootstrap" />
                                            <button class="keyword-input-button ripple-effect"><i
                                                    class="icon-material-outline-add"></i></button>
                                        </div>
                                        <div class="keywords-list"><!-- keywords go here --></div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12">
                                <div class="utf-submit-field">
                                    <h5>Upload Resume</h5>
                                    <div class="uploadButton margin-top-15 margin-bottom-30">
                                       <input type="file" name="cv" value="{{ $seeker->profile_image_path ??'' }}">
                                        <span class="uploadButton-file-name">Upload Resume (Docx, Doc, PDF) File.</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-xl-12 col-md-12 col-sm-12">
                                <div class="utf-submit-field">
                                    <h5>Career Description</h5>
                                    <textarea cols="40" rows="2" class="utf-with-border" placeholder="Career Description..." name="about">{{$seeker->about_me??''}}</textarea>
                                </div>
                            </div>
                            <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
                            type="submit">Update details <i class="icon-feather-chevron-right"></i></button>

                        </div>
                    </form>
                </div>
            </div>

            

        </div>
      

        <!-- Footer -->
    @endsection
