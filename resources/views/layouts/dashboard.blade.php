<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:24 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="">
    <meta name="theme-color" content="#ff8a00">
    <meta name="description" content="Job Portal HTML Template">
    <meta name="keywords" content="Employment, Naukri, Shine, Indeed, Job Posting, Job Provider">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>:: Job Word - Job Portal HTML Template ::</title>

    <!--  Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-grid.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800&amp;display=swap" rel="stylesheet">
</head>

<body>
    <!-- Preloader Start -->
    {{-- <div class="preloader">
    <div class="utf-preloader">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div> --}}
    <!-- Preloader End -->

    <!-- Wrapper -->
    <div id="wrapper">
        <!-- Header Container -->
        <header id="utf-header-container-block" class="fullwidth dashboard-header not-sticky">
            <div id="header">
                <div class="container">
                    <div class="utf-left-side">
                        <div id="logo"> <a href="index-1.html"><img src="images/logo.png" alt=""></a>
                        </div>
                        <nav id="navigation">
                            <ul id="responsive">
                                <li><a href="/home">Home</a>
                             
                                </li>
                                <li><a href="#">Find Jobs</a>
                                    <ul class="dropdown-nav">
                                        <li><a href="#"><i class="icon-feather-chevron-right"></i> Browse Jobs</a>
                                            <ul class="dropdown-nav">
                                                <li><a href="jobs-list-layout-leftside.html"><i
                                                            class="icon-feather-chevron-right"></i> Jobs
                                                        List Left
                                                        Sidebar</a></li>
                                                <li><a href="jobs-list-layout-rightside.html"><i
                                                            class="icon-feather-chevron-right"></i> Jobs
                                                        List Right
                                                        Sidebar</a></li>
                                                <li><a href="jobs-listing-with-map.html"><i
                                                            class="icon-feather-chevron-right"></i> Jobs List
                                                        With
                                                        Map</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="browse-companies.html"><i class="icon-feather-chevron-right"></i>
                                                Browse Companies</a></li>
                                        <li><a href="single-job-page.html"><i class="icon-feather-chevron-right"></i>
                                                Jobs Detail Page</a></li>
                                        <li><a href="single-company-profile.html"><i
                                                    class="icon-feather-chevron-right"></i> Company Profile
                                                Detail</a>
                                        </li>
                                        <li><a href="#"><i class="icon-feather-chevron-right"></i> Freelancer
                                                Tasks</a>
                                            <ul class="dropdown-nav">
                                                <li><a href="freelancers-bidding-tasks-list.html"><i
                                                            class="icon-feather-chevron-right"></i>
                                                        Freelancer Bidding
                                                        Task</a></li>
                                                <li><a href="freelancers-user-list-layout.html"><i
                                                            class="icon-feather-chevron-right"></i>
                                                        Freelancer User
                                                        List</a></li>
                                                <li><a href="single-freelancers-task-page.html"><i
                                                            class="icon-feather-chevron-right"></i>
                                                        Freelancer Task
                                                        Detail</a></li>
                                                <li><a href="single-freelancer-profile.html"><i
                                                            class="icon-feather-chevron-right"></i>
                                                        Freelancer Profile
                                                        Detail</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="#" class="current">User Panel</a>
                                    <ul class="dropdown-nav">
                                        <li class="active"><a href="dashboard.html"><i
                                                    class="icon-feather-chevron-right"></i> Dashboard</a>
                                        </li>
                                        <li><a href="dashboard-jobs-post.html"><i
                                                    class="icon-feather-chevron-right"></i> Manage Jobs
                                                Post</a></li>
                                        <li><a href="dashboard-manage-jobs.html"><i
                                                    class="icon-feather-chevron-right"></i> Manage Jobs</a>
                                        </li>
                                        <li><a href="dashboard-manage-resume.html"><i
                                                    class="icon-feather-chevron-right"></i> Manage
                                                Resume</a></li>
                                        <li><a href="dashboard-bookmarks.html"><i
                                                    class="icon-feather-chevron-right"></i> Bookmarks Jobs</a>
                                        </li>
                                        <li><a href="dashboard-manage-tasks.html"><i
                                                    class="icon-feather-chevron-right"></i> Freelancer
                                                Tasks</a>
                                            <ul class="dropdown-nav">
                                                <li><a href="dashboard-freelancer-manage-tasks-list.html"><i
                                                            class="icon-feather-chevron-right"></i> Freelancer Manage
                                                        Tasks</a></li>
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
                                        <li><a href="dashboard-reviews.html"><i
                                                    class="icon-feather-chevron-right"></i> Reviews</a></li>
                                        <li><a href="dashboard-my-profile.html"><i
                                                    class="icon-feather-chevron-right"></i> My Profile</a>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="#">Pages</a>
                                    <ul class="dropdown-nav">
                                        <li><a href="about-us.html"><i class="icon-feather-chevron-right"></i> About
                                                Us</a></li>
                                        <li><a href="login.html"><i class="icon-feather-chevron-right"></i> Login</a>
                                        </li>
                                        <li><a href="register.html"><i class="icon-feather-chevron-right"></i> Sign
                                                Up</a></li>
                                        <li><a href="checkout-page.html"><i class="icon-feather-chevron-right"></i>
                                                Order Checkout</a></li>
                                        <li><a href="order-confirmation.html"><i
                                                    class="icon-feather-chevron-right"></i> Order
                                                Confirmation</a></li>
                                        <li><a href="invoice-template.html"><i class="icon-feather-chevron-right"></i>
                                                Invoice Template</a></li>
                                        <li><a href="user-elements.html"><i class="icon-feather-chevron-right"></i>
                                                User Elements</a></li>
                                        <li><a href="icons-cheatsheet.html"><i class="icon-feather-chevron-right"></i>
                                                Icons Cheatsheet</a></li>
                                        <li><a href="faq-page.html"><i class="icon-feather-chevron-right"></i> FAQ
                                                Page</a></li>
                                        <li><a href="pages-404.html"><i class="icon-feather-chevron-right"></i> 404
                                                Page</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Blog</a>
                                    <ul class="dropdown-nav">
                                        <li><a href="blog-right-sidebar.html"><i
                                                    class="icon-feather-chevron-right"></i> Blog List Right
                                                Sidebar</a>
                                        </li>
                                        <li><a href="blog-left-sidebar.html"><i
                                                    class="icon-feather-chevron-right"></i> Blog List Left
                                                Sidebar</a>
                                        </li>
                                        <li><a href="blog-post-right-sidebar.html"><i
                                                    class="icon-feather-chevron-right"></i> Blog Detail
                                                Right
                                                Sidebar</a></li>
                                        <li><a href="blog-post-left-sidebar.html"><i
                                                    class="icon-feather-chevron-right"></i> Blog Detail
                                                Left
                                                Sidebar</a></li>
                                    </ul>
                                </li>
                                <li><a href="contact.html">Contact</a></li>
                            </ul>
                        </nav>
                        <div class="clearfix"></div>
                    </div>

                    <div class="utf-right-side">
                        <div class="utf-header-widget-item hide-on-mobile">
                            <div class="utf-header-notifications">
                                <div class="utf-header-notifications-trigger notifications-trigger-icon"> <a
                                        href="#"><i class="icon-feather-bell"></i><span>5</span></a> </div>
                                <div class="utf-header-notifications-dropdown-block">
                                    <div class="utf-header-notifications-headline">
                                        <h4>View All Notifications</h4>
                                    </div>
                                    <div class="utf-header-notifications-content">
                                        <div class="utf-header-notifications-scroll" data-simplebar>
                                            <ul>
                                                <li class="notifications-not-read"><a
                                                        href="dashboard-manage-resume.html"> <span
                                                            class="notification-icon"><i
                                                                class="icon-material-outline-group"></i></span> <span
                                                            class="notification-text"> <strong>John Williams</strong>
                                                            Applied for Jobs <span class="color_blue">Full Time</span>
                                                            <strong>Web Designer</strong></span></a></li>
                                                <li><a href="dashboard-manage-resume.html"><span
                                                            class="notification-icon"><i
                                                                class="icon-feather-briefcase"></i></span> <span
                                                            class="notification-text"> <strong>John
                                                                Williams</strong>
                                                            Applied for Jobs <span
                                                                class="color_green">Internship</span> <strong>Web
                                                                Designer</strong></span></a></li>
                                                <li><a href="dashboard-manage-resume.html"><span
                                                            class="notification-icon"><i
                                                                class="icon-feather-briefcase"></i></span> <span
                                                            class="notification-text"> <strong>John
                                                                Williams</strong>
                                                            Applied for Jobs <span class="color_yellow">Part
                                                                Time</span> <strong>Web Designer</strong></span></a>
                                                </li>
                                                <li><a href="dashboard-manage-resume.html"><span
                                                            class="notification-icon"><i
                                                                class="icon-material-outline-group"></i></span> <span
                                                            class="notification-text">
                                                            <strong>John Williams</strong>
                                                            Applied for Jobs <span class="color_blue">Full Time</span>
                                                            <strong>Web Designer</strong></span></a></li>
                                                <li><a href="dashboard-manage-resume.html"><span
                                                            class="notification-icon"><i
                                                                class="icon-material-outline-group"></i></span> <span
                                                            class="notification-text">
                                                            <strong>John Williams</strong>
                                                            Applied for Jobs <span class="color_yellow">Part
                                                                Time</span> <strong>Web Designer</strong></span></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);"
                                        class="utf-header-notifications-button ripple-effect utf-button-sliding-icon">See
                                        All Notifications<i class="icon-feather-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="utf-header-widget-item">
                            <div class="utf-header-notifications user-menu">
                                <div class="utf-header-notifications-trigger user-profile-title">
                                    <a href="#">
                                        <div class="user-avatar status-online"><img src="images/user_small_1.jpg"
                                                alt=""> </div>
                                        <div class="user-name">Hi, John!</div>
                                    </a>
                                </div>
                                <div class="utf-header-notifications-dropdown-block">
                                    <ul class="utf-user-menu-dropdown-nav">
                                        <li><a href="dashboard.html"><i class="icon-material-outline-dashboard"></i>
                                                Dashboard</a></li>
                                        <li><a href="dashboard-jobs-post.html"><i
                                                    class="icon-line-awesome-user-secret"></i> Manage Jobs
                                                Post</a>
                                        </li>
                                        <li><a href="dashboard-manage-jobs.html"><i
                                                    class="icon-material-outline-group"></i> Manage Jobs</a>
                                        </li>
                                        <li><a href="dashboard-bookmarks.html"><i class="icon-feather-heart"></i>
                                                Bookmarks Jobs</a></li>
                                        <li><a href="dashboard-my-profile.html"><i class="icon-feather-user"></i> My
                                                Profile</a></li>
                                        <li><a href="index-1.html"><i
                                                    class="icon-material-outline-power-settings-new"></i> Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <span class="mmenu-trigger">
                            <button class="hamburger utf-hamburger-collapse-item" type="button"> <span
                                    class="utf-hamburger-box-item">
                                    <span class="utf-hamburger-inner-item"></span>
                                </span> </button>
                        </span>
                    </div>
                </div>
            </div>
        </header>
        <div class="clearfix"></div>
        <!-- Header Container / End -->

        <!-- Dashboard Container -->
        <div class="utf-dashboard-container-aera">
            <!-- Dashboard Sidebar -->
            @include('includes.sidebar')
            <!-- Dashboard Sidebar / End -->

            <!-- Dashboard Content -->
            <div class="utf-dashboard-content-container-aera" data-simplebar>
                <div id="dashboard-titlebar" class="utf-dashboard-headline-item">
                    <div class="row">
                        <div class="col-xl-12">
                            @if(auth()->user()->role == 'job_seeker')<h3> Job_seeker Dashboard</h3>@endif
                            @if(auth()->user()->role == 'employer')<h3> Employer Dashboard</h3>@endif
                            @if(auth()->user()->role == 'admin')<h3> Admin Dashboard</h3>@endif


                            <nav id="breadcrumbs">
                                <ul>
                                    <li><a href="index-1.html">Home</a></li>
                                    <li>Dashboard</li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="utf-dashboard-content-inner-aera">

                    @yield('content')

                    <div class="utf-dashboard-footer-spacer-aera"></div>
                    <div class="utf-small-footer margin-top-15">
                        <div class="utf-small-footer-copyrights">Copyright &copy; 2021 All Rights Reserved.</div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Content End -->
        </div>
    </div>
    <!-- Wrapper / End -->

    <!-- Leave a Review for Freelancer Popup -->
    <div id="small-dialog" class="zoom-anim-dialog mfp-hide dialog-with-tabs">
        <div class="utf-signin-form-part">
            <ul class="utf-popup-tabs-nav-item">
                <li class="modal-title">User Add Notes</li>
            </ul>
            <div class="utf-popup-container-part-tabs">
                <div class="utf-popup-tab-content-item" id="tab2">
                    <form method="post" id="leave-review-form">
                        <textarea class="utf-with-border" placeholder="Add Notes" name="message2" id="message2" cols="7" required></textarea>
                    </form>
                    <button class="button full-width utf-button-sliding-icon ripple-effect" type="submit"
                        form="leave-review-form">Submit Your Note <i class="icon-feather-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
    <!-- Leave a Review Popup / End -->

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-migrate-3.0.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/mmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/tippy.all.min.js') }}"></script>
    <script src="{{ asset('assets/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-slider.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/snackbar.js') }}"></script>
    <script src="{{ asset('assets/js/clipboard.min.js') }}"></script>
    <script src="{{ asset('assets/js/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom_jquery.js') }}"></script>

    <!-- documentation: http://www.chartjs.org/docs/latest -->
    <script src="{{ asset('assets/js/chart.min.js') }}"></script>
    <script>
        Chart.defaults.global.defaultFontFamily = "Nunito";

        var config = {
            type: 'line',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct", "Nov", "Dec"],
                datasets: [{
                    label: "View User",
                    backgroundColor: 'rgba(255,138,0,0.08)',
                    borderColor: '#ff8a00',
                    borderWidth: "3",
                    data: [799, 630, 636, 644, 722, 680, 799, 722, 836, 644, 722, 780],
                    pointRadius: 4,
                    titleFontSize: 18,
                    pointHoverRadius: 4,
                    pointHitRadius: 10,
                    pointBackgroundColor: "#fff",
                    pointHoverBackgroundColor: "#fff",
                    pointBorderWidth: "3",
                }]
            },
            options: {
                responsive: true,
                tooltips: {
                    backgroundColor: '#333',
                    titleFontSize: 15,
                    titleFontColor: '#fff',
                    bodyFontColor: '#fff',
                    bodyFontSize: 13,
                    displayColors: false,
                    xPadding: 10,
                    yPadding: 10,
                    intersect: false
                },

                legend: {
                    display: false
                },
                title: {
                    display: false
                },

                scales: {
                    x: {
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Month'
                        }
                    },
                    y: {
                        type: 'category',
                        position: 'left',
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Request State'
                        },
                        reverse: true
                    }
                }
            }
        };

        window.onload = function() {
            var ctx = document.getElementById('canvas').getContext('2d');
            window.myLine = new Chart(ctx, config);
        };
    </script>
</body>

<!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:29 GMT -->

</html>
