@extends('layouts.dashboard')
@section('content')
    <div id="wrapper">

        <div class="clearfix"></div>

        <!-- Page Content-->
        <div class="container">
            <div class="row">
                <h3>{{ session('success') }}</h3>
                {{-- <div class="utf-companies-list-aera">
                    <div class="col-xl-12">
                        <div class="row">

                            <table border="1">
                                <tr>
                                    <th>Title</th>
                                    <th>Requirements</th>
                                    <th>Application Deadline</th>
                                    <th>Salary</th>
                                    <th>Job Location</th>

                                    <th>Job Type</th>
                                    <th>Experience</th>
                                    <th>Status</th>

                                    <th>Update</th>

                                </tr>
                                @foreach ($employers as $employer)
                                    @foreach ($employer->jobs as $job)
                                        <tr>
                                            <td>{{ $job->title }}</td>
                                            <td>{{ $job->requirements }}</td>
                                            <td>{{ $job->application_deadline }}</td>
                                            <td>{{ $job->salary }}</td>
                                            <td>{{ $job->location }}</td>

                                            <td>{{ $job->job_type }}</td>
                                            <td>{{ $job->experience_level }}</td>
                                            <td>{{ $job->status }}</td>
                                            <td><a href="{{ url('/employer/update/job', $job->employer->id) }}">edit</a></td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </table>



                        </div>
                    </div>
                </div> --}}

                <div class="utf-dashboard-content-inner-aera">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="dashboard-box margin-top-0">
                                <div class="headline">
                                    <h3>My Jobs Listings</h3>
                                </div>
                                <div class="content">
                                    @foreach ($employers as $employer)
                                        @foreach ($employer->jobs as $job)
                                            <ul class="utf-dashboard-box-list">







                                                <li>
                                                    <div class="utf-job-listing">
                                                        <div class="utf-job-listing-details">
                                                            <a href="dashboard-manage-resume.html"
                                                                class="utf-job-listing-company-logo"><img
                                                                    src="{{ asset('storage/'.$employer->company_logo) }}" alt="" /></a>
                                                            <div class="utf-job-listing-description">
                                                                <span
                                                                    class="dashboard-status-button utf-status-item red">Expired</span>
                                                                <h3 class="utf-job-listing-title">
                                                                    <a href="dashboard-manage-resume.html">{{ $job->title }}
                                                                       </a><span
                                                                        class="dashboard-status-button green"><i
                                                                            class="icon-material-outline-business-center"></i>
                                                                        {{$job->job_type}}</span>
                                                                </h3>
                                                                <div class="utf-job-listing-footer">
                                                                    <ul>
                                                                        <li>
                                                                            <i class="icon-feather-briefcase"></i>
                                                                            {{ $employer->industry }}
                                                                        </li>
                                                                        <li>
                                                                            <i class="icon-material-outline-date-range"></i>
                                                                            10 Jan, 2021
                                                                        </li>
                                                                        <li>
                                                                            <i
                                                                                class="icon-material-outline-account-balance-wallet"></i>
                                                                            {{ $job->salary }}
                                                                        </li>
                                                                        <li>
                                                                            <i
                                                                                class="icon-material-outline-location-on"></i>
                                                                            {{ $job->location }}
                                                                        </li>
                                                                    </ul>
                                                                    <div class="utf-buttons-to-right">
                                                                        <a href="{{ url('/employer/update/job', $job->id) }}"
                                                                            class="button green ripple-effect ico"
                                                                            title="Edit" data-tippy-placement="top"><i
                                                                                class="icon-feather-edit"></i></a>
                                                                        <a href="{{ url('/employer/delete/job/'.$job->id) }}"
                                                                            class="button red ripple-effect ico"
                                                                            title="Remove" data-tippy-placement="top"><i
                                                                                class="icon-feather-trash-2"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                               @endforeach
                               @endforeach

                                        </div>
                            </div>
                            <!-- Pagination -->


                        </div>

                    </div>
                </div>


                <!-- Pagination -->
                <div class="clearfix"></div>
                <div class="utf-pagination-container-aera margin-top-20 margin-bottom-40">

                    <nav class="pagination">
                        {{-- {{  $employers->links() }} --}}

                    </nav>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>


    </div>



    <!-- Mirrored from jobword.utouchdesign.com/jobword_ltr/browse-companies.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 14 Jul 2025 05:19:19 GMT -->

    </html>
@endsection
