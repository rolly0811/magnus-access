@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Virtual Event Participants
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Mega Virtual Event</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="virtualEventParticipantsController">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">@{{ details.event_id }}</h1>
        </div>
        <div class="box-body">
            <div class="form-group text-right">
                <a href="/f2f/export-attendees-nsrp/@{{ details.id }}" target="_blank" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel-o"></i> NSRP Database
                </a>
            </div>
            <table class="table table-bordered">
                <tr class="text-bold">
                    <td></td>
                    <td>Registered</td>
                    <td>Mismatched</td>
                    <td>Failed</td>
                    <td>Qualified</td>
                    <td>HOTS</td>
                    <td>Near Hire</td>
                    <td>Hired</td>
                    <td>Withdrawn</td>
                </tr>
                <tr>
                    <td><strong>Male</strong></td>
                    <td>@{{ result_summary.registered.male }}</td>
                    <td>@{{ result_summary.mismatched.male }}</td>
                    <td>@{{ result_summary.not_qualified.male }}</td>
                    <td>@{{ result_summary.qualified.male }}</td>
                    <td>@{{ result_summary.hots.male }}</td>
                    <td>@{{ result_summary.near_hire.male }}</td>
                    <td>@{{ result_summary.placed.male }}</td>
                    <td>@{{ result_summary.withdrawn.male }}</td>
                </tr>
                <tr>
                    <td><strong>Female</strong></td>
                    <td>@{{ result_summary.registered.female }}</td>
                    <td>@{{ result_summary.mismatched.female }}</td>
                    <td>@{{ result_summary.not_qualified.female }}</td>
                    <td>@{{ result_summary.qualified.female }}</td>
                    <td>@{{ result_summary.hots.female }}</td>
                    <td>@{{ result_summary.near_hire.female }}</td>
                    <td>@{{ result_summary.placed.female }}</td>
                    <td>@{{ result_summary.withdrawn.female }}</td>
                </tr>
                <tr>
                    <td><strong>Not Specified</strong></td>
                    <td>@{{ result_summary.registered.nogender }}</td>
                    <td>@{{ result_summary.mismatched.nogender }}</td>
                    <td>@{{ result_summary.not_qualified.nogender }}</td>
                    <td>@{{ result_summary.qualified.nogender }}</td>
                    <td>@{{ result_summary.hots.nogender }}</td>
                    <td>@{{ result_summary.near_hire.nogender }}</td>
                    <td>@{{ result_summary.placed.nogender }}</td>
                    <td>@{{ result_summary.withdrawn.nogender }}</td>
                </tr>
                <tr class="active text-bold">
                    <td>Total</td>
                    <td>
                        @{{ result_summary.registered.male + result_summary.registered.female + result_summary.registered.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.mismatched.male + result_summary.mismatched.female + result_summary.mismatched.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.not_qualified.male + result_summary.not_qualified.female + result_summary.not_qualified.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.qualified.male + result_summary.qualified.female + result_summary.qualified.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.hots.male + result_summary.hots.female + result_summary.hots.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.near_hire.male + result_summary.near_hire.female + result_summary.near_hire.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.placed.male + result_summary.placed.female + result_summary.placed.nogender }}
                    </td>
                    <td>
                        @{{ result_summary.withdrawn.male + result_summary.withdrawn.female + result_summary.withdrawn.nogender }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Major Sponsors</h1>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-striped">
                <tr class="bg-blue">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th style="width: 120px;">Details</th>
                </tr>
                <tr ng-repeat="p in participants.major_sponsors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        <a href="/virtual-events/participant-details/@{{ p.id }}" target="_self" class="btn btn-xs btn-default btn-block">View</a>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <div class="box box-primary" ng-if="participants.minor_sponsors.length > 0">
        <div class="box-header with-border">
            <h1 class="box-title">Minor Sponsors</h1>
        </div>
        <div class="box-body">
        <table class="table table-bordered table-striped">
                <tr class="bg-blue">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th style="width: 120px;">Details</th>
                </tr>
                <tr ng-repeat="p in participants.minor_sponsors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        <a href="/virtual-events/participant-details/@{{ p.id }}" target="_self" class="btn btn-xs btn-default btn-block">View</a>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="box box-primary" ng-if="participants.exhibitors.length > 0">
        <div class="box-header with-border">
            <h1 class="box-title">Exhibitors</h1>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-striped">
                <tr class="bg-blue">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th style="width: 120px;">Details</th>
                </tr>
                <tr ng-repeat="p in participants.exhibitors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        <a href="/virtual-events/participant-details/@{{ p.id }}" target="_self" class="btn btn-xs btn-default btn-block">View</a>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="form-group">
        <div class="row">
            <div class="col-md-8 col-sm-6">
                <div class="btn-group">
                    <button class="btn" 
                        ng-class="applicants_view == 'registered' ? 'btn-primary' : 'btn-default'"
                        ng-click="changeApplicantView('registered')">
                    Registered Applicants
                    </button>
                    <button class="btn" 
                        ng-class="applicants_view == 'attendees' ? 'btn-primary' : 'btn-default'"
                        ng-click="changeApplicantView('attendees')">
                        Event Attendees
                    </button>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <input type="text" placeholder="Search" class="form-control" ng-model="applicant_search">
            </div>
        </div>
    </div>
    <div class="box box-warning" ng-if="applicants_view == 'registered'">
        <div class="box-header with-border">
            <h1 class="box-title">@{{ applicants.length }} Registered Applicant(s)</h1>
        </div>
        <div class="box-body">
            <table class="table table-bordered">
                <tr class="bg-orange">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th style="width:150px;">Date Registered</th>
                </tr>
                <tr ng-repeat="a in applicants | filter:applicant_search">
                    <td>@{{ a.firstname }} @{{ a.lastname }}</td>
                    <td>@{{ a.email }}</td>
                    <td>@{{ a.contact_no }}</td>
                    <td>@{{ a.date_registered }}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="box box-primary" ng-if="applicants_view == 'attendees'">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="box-title">@{{ attendees.length }} Attendees</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="/f2f/export-attendees/@{{ details.id }}" target="_blank" class="btn btn-success btn-sm">
                        <i class="fa fa-file-excel-o"></i> Export Attendees
                    </a>
                </div>
            </div> 
        </div>
        <div class="box-body">
            <table class="table table-bordered">
                <tr class="bg-primary">
                    <th>Applicant Number</th>
                    <th>Applicant</th>
                    <th>Contact Number</th>
                    <th>City</th>
                    <th>Province</th>
                    <th>Applying For</th>
                    <th>Attended</th>
                    <th>Date Attended</th>
                    <th style="width:140px;">Resume/NSRP</th>
                </tr>
                <tr ng-repeat="a in attendees | filter:applicant_search">
                    <td>@{{ a.id }}</td>
                    <td>@{{ a.firstname }} @{{ a.lastname }}</td>
                    <td>@{{ a.contact_no }}</td>
                    <td>@{{ a.municipality }}</td>
                    <td>@{{ a.province }}</td>
                    <td>@{{ a.applying_for }}</td>
                    <td>Confirmed By: @{{ a.confirmed_by }}</td>
                    <td>@{{ a.date_attended }}</td>
                    <td>
                        <a ng-if="a.resume" class="btn btn-xs btn-primary" target="_blank" href="https://magnusjobfair.com/uploads/applicants/resume/@{{ a.user_id }}/@{{ a.resume }}">
                            <i class="fa fa-file-pdf-o"></i> Resume
                        </a>
                        <a ng-if="!a.resume" class="btn btn-xs btn-danger" target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.applicant_id }}">
                            <i class="fa fa-file-pdf-o"></i> Resume
                        </a>
                        <a class="btn btn-xs btn-warning" target="_blank" href="https://magnusjobfair.com/pdf/applicant-nsrp/@{{ a.applicant_id }}">
                            <i class="fa fa-file-pdf-o"></i> NSRP
                        </a>
                    </td>
                </tr>
            </table>
        </div>
    </div>

</section>
@endsection