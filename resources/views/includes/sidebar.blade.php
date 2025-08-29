<div class="utf-dashboard-sidebar-item">
    <div class="utf-dashboard-sidebar-item-inner" data-simplebar>
        <div class="utf-dashboard-nav-container">
            <!-- Responsive Navigation Trigger -->
            <a href="#" class="utf-dashboard-responsive-trigger-item"> <span
                    class="hamburger utf-hamburger-collapse-item"> <span class="utf-hamburger-box-item">
                        <span class="utf-hamburger-inner-item"></span> </span> </span> <span
                    class="trigger-title">Dashboard
                    Navigation Menu</span> </a>
            <!-- Navigation -->
            <div class="utf-dashboard-nav">
                <div class="utf-dashboard-nav-inner">
                    <div class="dashboard-profile-box">
                        <span class="avatar-img">
                            <img alt="" src="images/user-avatar-placeholder.png" class="photo">
                        </span>
                        <div class="user-profile-text">
                            <span class="fullname">{{auth()->user()->name}}</span>
                            <span class="user-role">Software Engineer</span>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <ul>
                        <li class="active"><a href="dashboard.html"><i class="icon-material-outline-dashboard"></i>
                                Dashboard</a></li>
                        
                            @if(auth()->user()->role == 'employer')
                        <li><a href="/employer/create/job"><i class="icon-material-outline-group"></i>Create Jobs
                                <span class="nav-tag">5</span></a></li>
                                <li><a href="/employer/jobs/show"><i class="icon-material-outline-group"></i>Show Jobs
                                <span class="nav-tag">5</span></a></li>
                                 <li><a href="/employer/jobs/show"><i class="icon-material-outline-group"></i>Update Jobs
                                <span class="nav-tag">5</span></a></li>
                                 <li><a href="/employer/upload"><i class="icon-material-outline-group"></i>Upload Details
                                <span class="nav-tag">5</span></a></li>
                                
                            @endif
                            @if(auth()->user()->role == 'job_seeker')
                        <li><a href="/job_seeker/edit"><i class="icon-line-awesome-user-secret"></i> update details
                            </a></li>
                               
                        {{-- <li><a href="/upload/seekers"><i
                                    class="icon-material-outline-supervisor-account"></i>
                                Manage Resume</a>
                        </li> --}}
                       
                        
                        <li><a href="/job_seeker/upload/details"><i class="icon-feather-heart"></i>
                                upload details</a></li>
                             @endif
                        <li><a href="#"><i class="icon-line-awesome-file-text"></i> Freelancer
                                Tasks</a>
                            <ul class="dropdown-nav">
                                @if(auth()->user()->role == 'job_seeker')
                                <li><a href="/job_seeker/show/job"><i
                                            class="icon-feather-chevron-right"></i> Show Job
                                        </a></li>
                                        @endif
                                <li><a href="dashboard-manage-bidders-list.html"><i
                                            class="icon-feather-chevron-right"></i>
                                        Freelancer Manage
                                        Bidders</a></li>
                                <li><a href="dashboard-freelancer-active-bids.html"><i
                                            class="icon-feather-chevron-right"></i>
                                        Freelancer Active
                                        Bids</a></li>
                                <li><a href="dashboard-freelancer-add-post-bids.html"><i
                                            class="icon-feather-chevron-right"></i>
                                        Freelancer Post
                                        Bids</a></li>
                            </ul>
                        </li>
                        <li><a href="dashboard-reviews.html"><i class="icon-material-outline-rate-review"></i>
                                Reviews</a>
                        </li>
                         @if(auth()->user()->role == 'employer')
                        <li><a href="/employer/profile"><i class="icon-feather-user"></i> My
                                Profile</a></li>
                                @endif
                        @if(auth()->user()->role == 'job_seeker')
                        <li><a href="/job_seeker/profile"><i class="icon-feather-user"></i> My
                                Profile</a></li>
                                @endif
                        <li><a href="/job-seeker/logout"><i class="icon-material-outline-power-settings-new"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
