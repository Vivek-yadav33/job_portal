@extends('layouts.dashboard')
@section('content')
    <div id="wrapper">

        <div class="clearfix"></div>
        <!-- Header Container / End -->


        <!-- Titlebar End -->

        <!-- Page Content-->
        <div class="container">
            <div class="row">
                @foreach ($jobs as $job )
                    
               
                   <div class="utf-boxed-list-item margin-bottom-60">
                        <div class="utf-boxed-list-headline-item">
                            <h3><i class="icon-material-outline-business-center"></i> Applied Job</h3>
                        </div>
                        <div class="utf-listings-container-part compact-list-layout">
                            <a href="single-job-page.html" class="utf-job-listing">
                                <div class="utf-job-listing-details">
                                    <div class="utf-job-listing-company-logo"> <img src="{{ asset('storage/'.$job->employer->company_logo) }}"
                                            alt=""> </div>
                                    <div class="utf-job-listing-description">
                                        <span class="dashboard-status-button utf-job-status-item green"><i
                                                class="icon-material-outline-business-center"></i>{{ $job->job_type }}</span>
                                        <h3 class="utf-job-listing-title">{{$job->title}}</h3>
                                        <div class="utf-job-listing-footer">
                                            <ul>
                                                <li><i class="icon-feather-briefcase"></i> {{$job->employer->industry}}</li>
                                                <li><i class="icon-material-outline-account-balance-wallet"></i>
                                                    {{$job->salary}}</li>
                                                <li><i class="icon-material-outline-location-on"></i>{{ $job->location }}
                                                    </li>
                                                <li><i class="icon-material-outline-access-time"></i> 15 Minute Ago
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <span class="bookmark-icon"></span>
                            </a>
                        
                           
                      
                        </div>
                        <div class="utf-centered-button margin-top-10"> <a href="jobs-list-layout-leftside.html"
                                class="button utf-button-sliding-icon">View More <i
                                    class="icon-feather-chevron-right"></i></a> </div>
                    </div>
                    @endforeach
                
                    <div class="utf-companies-list-aera">
                        <div class="col-xl-12">
    <div class="row">
        @foreach ($jobs as $job)
            
       
        
        @endforeach
    </div>
</div>

					</div>
                

                <!-- Pagination -->
                <div class="clearfix"></div>
                <div class="utf-pagination-container-aera margin-top-20 margin-bottom-40">

                    <nav class="pagination">
						{{  $jobs->links() }}
                        {{-- <ul>
                            <li class="utf-pagination-arrow"><a href="#" class="ripple-effect"><i
                                        class="icon-material-outline-keyboard-arrow-left"></i></a></li>
                            <li><a href="#" class="ripple-effect current-page">1</a></li>
                            <li><a href="#" class="ripple-effect">2</a></li>
                            <li><a href="#" class="ripple-effect">3</a></li>
                            <li class="utf-pagination-arrow"><a href="#" class="ripple-effect"><i
                                        class="icon-material-outline-keyboard-arrow-right"></i></a></li>
                        </ul> --}}
                    </nav>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>

    <!-- Subscribe Block Start -->

    <!-- Subscribe Block End -->

    <!-- Footer -->

    <!-- Footer / End -->
    </div>
    <!-- Wrapper / End -->

    <!-- Sign In Popup -->

    <!-- Sign In Popup / End -->

    <!-- Scripts -->

    </body>

    <!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/browse-companies.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:19 GMT -->

    </html>
@endsection
