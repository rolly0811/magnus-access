@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    VIRTUAL EVENTS REGISTRATION ACCESS
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Company Details</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="virtualEventParticipantDetailsController">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">
                @{{ event.details.event_id_str }} | @{{ event.details.event_title }}
            </h1>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label for="">Start Date : </label> @{{ event.details.start_date }}
            </div>
            <div class="form-group">
                <label for="">End Date : </label> @{{ event.details.end_date }}
            </div>
            <div class="form-group">
                <label for="">Duration : </label> @{{ event.details.duration }}
            </div>
        </div>
    </div>
    <div class="box">
        <div class="box-header with-border bg-green">
            <h1 class="box-title">
                @{{ event.details.package_type == 1 ? 'MAJOR SPONSOR' : (event.details.package_type == 2 ? 'MINOR SPONSOR' : 'EXHIBITOR') }}
            </h1>
        </div>
        <div class="box-body">
            <table class="table table-bordered">
                <tr>
                    <td>
                        <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> Assigned Area
                    </td>
                    <td>
                        <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> Allowed Company Chat Sub-User
                    </td>
                    <td>
                        <button class="btn btn-xs"  ng-class="event.details.package_type < 3 ? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> View/Download Q Form
                    </td>
                </tr>
                <tr>
                    <td>
                        <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> Exhibit Room
                    </td>
                    <td>
                    <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> Allowed File Upload
                    </td>
                    <td>
                        <button class="btn btn-xs" ng-class="event.details.package_type < 3 ? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> Banner (500x100 pixels) 3 Banners
                    </td>
                </tr>
                <tr>
                    <td>
                        <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> View/Download Applicant Resume
                    </td>
                    <td>
                        <button class="btn btn-xs" ng-class="event.details.package_type < 3? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> Allowed Image Ad Inside Exhibit Room
                    </td>
                    <td>
                        <button class="btn btn-xs"  ng-class="event.details.package_type < 3 ? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> Assigned Career Manager Event Duration
                    </td>
                </tr>
                <tr>
                    <td>
                        <button class="btn btn-xs btn-success">
                            <i class="fa fa-check"></i>
                        </button> Allowed External Link
                    </td>
                    <td>
                        <button class="btn btn-xs" ng-class="event.details.package_type < 2 ? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> Allowed Youtube Link (company video)
                    </td>
                    <td>
                        <button class="btn btn-xs" ng-class="event.details.package_type < 2 ? ' btn-success' : 'btn-default'">
                            <i class="fa fa-check"></i>
                        </button> Assigned Pre-Event Career Managers to screen applicants in advance
                    </td>
                </tr>
            </table>
            <hr />
            <div class="form-group">
                <label>EXHIBIT ROOM FOR APPLICANT</label>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Company Information</label>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <img height="60" src="/uploads/companies/@{{ event.details.company_id }}/@{{ event.details.logo }}" alt="">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="">Company Name</label>
                                    <input type="text" class="form-control input-sm" readonly ng-model="event.details.company_name">
                                </div>
                                <div class="form-group">
                                    <label for="">Office Address</label>
                                    <textarea class="form-control input-sm" readonly ng-model="event.details.full_address"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Website</label>
                            <input type="text" class="form-control input-sm" readonly ng-model="event.details.website"/>
                        </div>

                        @if(Auth::user()->account_type == 'admin')
                        <div class="form-group" ng-if="event.details.package_type == 1">
                            <label for="">Event Hall Display Video</label>
                            <input type="file" class="form-control input-sm" accept="video/mp4" name="event_hall_media"/>
                        </div>
                        <div class="form-group" ng-if="event.details.package_type == 2">
                            <label for="">Event Hall Display Image</label>
                            <input type="file" class="form-control input-sm" accept="image/gif, image/jpeg, image/png" name="event_hall_media"/>
                        </div>
                        @endif
                        
                        <div class="form-group" ng-if="event.details.package_type == 1"><!-- IF MAJOR SPONSOR-->
                            <label for="">Youtube Link</label> &emsp;
                            <input ng-model="event.details.media_file" name="youtube_video" class="form-control input-sm">
                            <div class="text-right"><a class="font-sm" href="https://magnusjobfair.com/template/images/youtube-link.png" target="_blank">Where to find the right link?</a></div>
                        </div>

                        <div class="form-group" ng-if="event.details.package_type == 2"><!-- IF MINOR SPONSOR-->
                            <label for="">Image File</label> &emsp;
                            <input type="file" class="form-control input-sm" name="image" accept="image/png, image/jpeg">
                        </div>
                        
                        <div class="form-group">
                            <label for="">Introduction</label>
                            <div>
                                <small>Introduction should be 1 paragraph long 50 words and 300 characters</small>
                            </div>
                            <textarea class="form-control input-sm" rows="7" name="introduction" ng-model="event.details.introduction"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="">Generic Greetings</label>
                            <textarea class="form-control input-sm" rows="5" name="generic_greetings" ng-model="event.details.generic_greetings"></textarea>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="">Type of Link</label>
                            <input type="text" class="form-control input-sm" name="link[]" ng-model="event.details.links[0]">
                        </div>
                        <div class="form-group">
                            <label for="">Type of Link</label>
                            <input type="text" class="form-control input-sm" name="link[]" ng-model="event.details.links[1]">
                        </div>
                        <div class="form-group">
                            <label for="">Upload files for the applicant to download</label>
                            <input type="file" class="form-control input-sm" name="file[]">
                            <small ng-if="event.details.files[0]">
                                <a href="/uploads/projects/@{{ id }}/@{{ event.details.files[0] }}">View Uploaded File</a>
                            </small>
                        </div>
                        <div class="form-group">
                            <input type="file" class="form-control input-sm" name="file[]">
                            <small ng-if="event.details.files[1]">
                                <a href="/uploads/projects/@{{ id }}/@{{ event.details.files[1] }}">View Uploaded File</a>
                            </small>
                        </div>
                        <div class="form-group">
                            <input type="file" class="form-control input-sm" name="file[]">
                            <small ng-if="event.details.files[2]">
                                <a href="/uploads/projects/@{{ id }}/@{{ event.details.files[0] }}">View Uploaded File</a>
                            </small>
                        </div>
                    </div>
                </div>
                {{ csrf_field() }}
                <div class="form-group text-right">
                    <button class="btn btn-primary">
                        <i class="fa fa-check"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Job Vacancies</h1>
        </div>
        <div class="box-body">
            <div class="form-group text-right">
                <button class="btn btn-sm btn-default" ng-click="addJobVacancy()">
                    <i class="fa fa-plus"></i> Add Job Vacancy
                </button>
            </div>
            <table class="table table-bordered">
                <tr class="bg-gray">
                    <th>Job Title</th>
                    <th>Vacancies</th>
                    <th>Job Description</th>
                    <th>Qualifications</th>
                    <th>Compensation and Benefit</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <tr ng-if="event.job_vacancies.length == 0">
                    <td colspan="7">
                        No Records Found.
                    </td>
                </tr>
                <tr ng-repeat="(idx, v) in event.job_vacancies">
                    <td>@{{ v.job_title }}</td>
                    <td>@{{ v.job_vacancies }}</td>
                    <td>@{{ v.job_description }}</td>
                    <td>@{{ v.qualifications }}</td>
                    <td>@{{ v.compensation }}</td>
                    <td>@{{ v.status == 1 ? 'Open' : 'Closed' }}</td>
                    <td>
                        <button class="btn btn-xs btn-warning" ng-click="editJobVacancy(idx, v)">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-xs btn-danger" ng-click="deleteJobVacancy(idx, v)">
                            <i class="fa fa-close"></i>
                        </button>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    @if(Auth::user()->account_type == 'admin')
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Event Recruiters</h1>
        </div>
        <div class="box-body">
            <div class="form-group text-right">
                <button class="btn btn-sm btn-primary" ng-click="getUsers()">
                    <i class="fa fa-plus"></i> Add Recruiter
                </button>
            </div>
            <table class="table table-bordered">
                <tr class="bg-gray">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact No</th>
                    <th style="width: 120px;">Remove</th>
                </tr>
                <tr ng-repeat="r in event.recruiters">
                    <td>@{{ r.name }}</td>
                    <td>@{{ r.email }}</td>
                    <td>@{{ r.contact_no }}</td>
                    <td>
                        <button class="btn btn-xs btn-danger" ng-click="removeRecruiter(idx, r)">
                            <i class="fa fa-close"></i> Remove Recruiter
                        </button>
                    </td>
                </tr>
                <tr ng-if="event.recruiters.length == 0">
                    <td colspan="3">No Records Found</td>
                </tr>
            </table>
        </div>
    </div>
    @endif

    @if(Auth::user()->account_type == 'career-manager' || Auth::user()->account_type == 'admin')
    <div class="text-center">
        <a target="_self" href="/virtual-events/participant-details/@{{ id }}/virtual-room" class="btn btn-lg btn-primary">
            <i class="fa fa-building"></i> Enter Virtual Room
        </a>
    </div>
    @else
        @if(Auth::user()->account_type == 'company') 
        <div class="text-center">
            <a target="_self" href="/virtual-events/participant-details/@{{ id }}/virtual-room" class="btn btn-lg btn-primary">
                <i class="fa fa-building"></i> Enter Virtual Room
            </a>
        </div>
        @endif
    @endif

    <!-- Modal -->
    <div id="jobVacanyModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Job Vacancy</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="form-group">
                                <label for="">Job Title</label>
                                <input type="text" class="form-control input-sm" ng-model="job_vacancy.job_title">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="">Vacancies</label>
                                <input type="number" class="form-control input-sm" ng-model="job_vacancy.job_vacancies">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">Job Description</label>
                        <textarea class="form-control input-sm" rows="7" style="resize:none;" ng-model="job_vacancy.job_description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Qualifications</label>
                        <textarea class="form-control input-sm" rows="7" style="resize:none;" ng-model="job_vacancy.qualifications"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Compensation and Benefit</label>
                        <textarea class="form-control input-sm" rows="7" style="resize:none;" ng-model="job_vacancy.compensation"></textarea>
                    </div>
                    <div class="form-group">
                        <input type="checkbox" ng-model="job_vacancy.status" ng-true-value="1" ng-false-value="0"> This job vacancy is open
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" ng-click="saveJobVacancy()">
                       <i class="fa fa-check"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="usersModal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Users</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                        <tr ng-repeat="(idx, u) in users">
                            <td>@{{ u.name }}</td>
                            <td>@{{ u.email }}</td>
                            <td>
                                <button class="btn btn-xs btn-primary" ng-click="addRecruiter(idx, u)">
                                    <i class="fa fa-check"></i> Add as Recruiter
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection