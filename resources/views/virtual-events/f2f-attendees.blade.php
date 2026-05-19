@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Event Attendees
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">F2F Attendees</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="f2fAttendeesCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="box-title">
                            @{{ details.event_id }}
                        </h1>
                        <div style="margin-top: 5px;">
                            From : @{{ details.start_date }} &emsp; To : @{{ details.end_date }}
                        </div>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a target="_blank" href="/virtual-events/@{{ details.id }}/export-f2f-attendees" class="btn btn-sm btn-success">
                            <i class="fa fa-file-excel-o"></i> Export to CSV
                        </a>
                    </div>
                </div>
            </h1>
        </div>
        <div class="box-body">
            <table class="table table-bordered">
                <thead>
                    <tr class="bg-blue">
                        <td>Name</td>
                        <td>Email</td>
                        <td>Contact Number</td>
                        <td>City</td>
                        <td>Province</td>
                        <td>Applying For</td>
                        <td>Date Attended</td>
                        <td>Confirmed By</td>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="a in attendees">
                        <td>@{{ a.lastname }}, @{{ a.firstname }}</td>
                        <td>@{{ a.email }}</td>
                        <td>@{{ a.contact_no }}</td>
                        <td>@{{ a.municipality }}</td>
                        <td>@{{ a.province }}</td>
                        <td>@{{ a.applying_for }}</td>
                        <td>@{{ a.date_attended }}</td>
                        <td>@{{ a.confirmed_by }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection