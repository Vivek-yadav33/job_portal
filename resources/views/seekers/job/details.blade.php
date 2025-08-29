@extends('layouts.dashboard')
@section('content')
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/single-company-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:22 GMT -->



<!-- Preloader End -->

<!-- Wrapper -->
<div id="wrapper"> 
 <h1>{{ $job->title }}</h1>
  <div class="single-page-header" data-background-image="images/single-company.jpg">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="utf-single-page-header-inner-aera">
            <div class="utf-left-side">
              <div class="utf-header-image"><img src="{{ asset('/storage/' . $job->employer?->company_logo ?? '')  }}" alt=""></div>
              <div class="utf-header-details">
			    <ul>
                  <li>Afghanistan <img class="flag" src="images/flags/af.svg" alt="" title="Afghanistan" data-tippy-placement="top"></li>                  
                </ul>
                <h3>{{ $job->employer->company_name }} <span class="utf-verified-badge" title="Verified" data-tippy-placement="top"></span></h3>
				<h4 class="text-muted"><i class="icon-material-outline-business-center"></i> {{ $job->employer->website }}</h4>
				<h5><i class="icon-material-outline-location-on"></i> {{$job->employer->location}}</h5>
				<div class="utf-star-rating" data-rating="4.9"></div>                
              </div>
            </div>            
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Page Content -->
  <form action="">
	<div class="container">
    <div class="row"> 
      <div class="col-xl-8 col-lg-8 utf-content-right-offset-aera">
        <div class="utf-single-page-section-aera">
		  <div class="utf-boxed-list-headline-item">
            <h3><i class="icon-feather-info"></i> About Company Details</h3>
          </div>
		  <div >
			<h3>Title</h3>
			<p>{{$job->title}}</p>
			  <h3>Job Description</h3>
			  <p>{{$job->employer->description}}

			  </p>
		  </div>
		  <div>
			<h3>Salary</h3>
			<p>{{$job->salary}}</p>
			<h3>Job Type</h3>
			<p>{{$job->job_type}}</p>
			<h3>Experience</h3>
			<p>{{$job->experience_level}}</p>
			<h3>Status</h3>
			<p>{{$job->status}}</p>
			<h3>Requirements</h3>
			<p>{{$job->requirements}}</p>
		  </div>
         <h1></h1>
		  
        </div>
        
                
        
        
      </div>
      
      <!-- Sidebar -->
      
    </div>
  </div>
          <button class="button full-width utf-button-sliding-icon ripple-effect margin-top-10"
				type="submit">Apply Job <i class="icon-feather-chevron-right"></i></button>
  </form>
  
  
</div>






<!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/single-company-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:23 GMT -->
</html>
@endsection