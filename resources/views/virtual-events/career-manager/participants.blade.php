@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Virtual Event Details
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Mega Virtual Event</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="virtualEventParticipantsController">
    <div class="box box-primary">
        <div class="box-body">
            <div class="row">
                <div class="col-sm-6 text-right">
                    <img width="100%" src="https://magnusjobfair.com/uploads/virtual-events/@{{ event_details.event_type == 1 ? 'mega' : 'exclusive' }}/@{{ event_details.id }}/@{{ event_details.poster }}" alt="">
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <h4 class="no-margin">Event ID: @{{ event_details.event_id }}</h4>
                    </div>
                    <div class="form-group">
                        <h4 class="no-margin">Event Title : @{{ event_details.event_title }}</h4>
                    </div>
                    <div class="form-group">
                        <h4 class="no-margin">Date : @{{ event_details.start_date | date : 'MM/dd/yyyy' }} - @{{ event_details.end_date | date : 'MM/dd/yyyy' }} (@{{ event_details.duration }} Days)</h4>
                    </div>
                    <div class="form-group">
                        <p ng-bind-html="event_details.description"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Participants</h1>
        </div>
        <div class="box-body">
            <label for="">MAJOR SPONSORS</label>
            <table class="table table-bordered table-striped">
                <tr class="bg-blue">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th>Requested By</th>
                    <th>Handler</th>
                    <th style="width:100px;">Enter Room</th>
                </tr>
                <tr ng-repeat="p in participants.major_sponsors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        @{{ p.requested_by }}
                    </td>
                    <td>
                        @{{ p.handler }}
                    </td>
                    <td>
                        <a target="_self" href="/cm/virtual-events/participant-details/@{{ p.id }}/virtual-room" class="btn btn-xs btn-success btn-block">Enter Room</a>
                    </td>
                </tr>
            </table>
            <br>
            <label for="">MINOR SPONSORS</label>
            <table class="table table-bordered table-striped">
                <tr class="bg-green">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th>Requested By</th>
                    <th>Handler</th>
                    <th style="width:100px;">Enter Room</th>
                </tr>
                <tr ng-repeat="p in participants.minor_sponsors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        @{{ p.requested_by }}
                    </td>
                    <td>
                        @{{ p.handler }}
                    </td>
                    <td>
                        <a target="_self" href="/cm/virtual-events/participant-details/@{{ p.id }}/virtual-room" class="btn btn-xs btn-success btn-block">Enter Room</a>
                    </td>
                </tr>
            </table>

            <br>
            <label for="">EXHIBITORS</label>
            <table class="table table-bordered table-striped">
                <tr class="bg-orange">
                    <th>Company</th>
                    <th>Generated Code</th>
                    <th>Requested By</th>
                    <th>Handler</th>
                    <th style="width:100px;">Enter Room</th>
                </tr>
                <tr ng-repeat="p in participants.exhibitors">
                    <td>
                        @{{ p.company_name }}
                    </td>
                    <td>
                        @{{ p.generated_code }}
                    </td>
                    <td>
                        @{{ p.requested_by }}
                    </td>
                    <td>
                        @{{ p.handler }}
                    </td>
                    <td>
                        <a target="_self" href="/cm/virtual-events/participant-details/@{{ p.id }}/virtual-room" class="btn btn-xs btn-success btn-block">Enter Room</a>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="box box-warning">
        <div class="box-header with-border">
            <h1 class="box-title">@{{ applicants.length }} Registered Applicant(s)</h1>
        </div>
        <div class="box-header">
            <table class="table table-bordered">
                <tr class="bg-orange">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th style="width:150px;">Date Registered</th>
                </tr>
                <tr ng-repeat="a in applicants">
                    <td>@{{ a.firstname }} @{{ a.lastname }}</td>
                    <td>@{{ a.email }}</td>
                    <td>@{{ a.contact_no }}</td>
                    <td>@{{ a.date_registered }}</td>
                </tr>
            </table>
        </div>
    </div>
</section>
@endsection