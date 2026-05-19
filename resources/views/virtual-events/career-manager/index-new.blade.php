@extends('layouts.admin')
@section('content')
<div ng-controller="virtualEventMegacontroller">
  <!-- Main content -->
  <section class="content container-fluid">
    <div class="form-group">
      <div class="btn-group">
        <button class="btn btn-sm" ng-class="status == 'on-going' ? 'btn-primary' : 'btn-default'" ng-click="filterResults('on-going')">Ongoing</button>
        <button class="btn btn-sm" ng-class="status == 'upcoming' ? 'btn-primary' : 'btn-default'"  ng-click="filterResults('upcoming')">Upcoming</button>
        <button class="btn btn-sm" ng-class="status == 'expired' ? 'btn-primary' : 'btn-default'"  ng-click="filterResults('expired')">Expired</button>
        <button class="btn btn-sm" ng-class="status == 'all' ? 'btn-primary' : 'btn-default'"  ng-click="filterResults('all')">All</button>
      </div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">JOB FAIR/SRA</h1>
        </div>
        
        <div class="box-body virtual-event-cont">
            <!-- <a ng-repeat="e in events" href="/cm/virtual-events/@{{ e.id }}" class="v-details">
              <img class="poster" src="@{{client_url}}/uploads/virtual-events/mega/@{{e.id}}/@{{e.poster}}" height="100">
              <div>
                @{{ e.event_title }}
              </div>
            </a> -->
           
            <table class="table table-bordered">
              <thead>
                <tr class="bg-primary">
                  <th>Event ID</th>
                  <th>Event Title</th>
                  <th>Start</th>
                  <th>End</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="e in events">
                  <td>
                    <a href="/cm/virtual-events/@{{ e.id }}" target="_blank">@{{ e.event_id }}</a>
                  </td>
                  <td>@{{ e.event_title }}</td>
                  <td>@{{ e.start_date }}</td>
                  <td>@{{ e.end_date }}</td>
                  <td>@{{ e.event_status }}</td>
                </tr>
                <tr ng-if="events.length == 0">
                  <td colspan="5" class="text-center">No records found</td>
                </tr>
              </tbody>
            </table>
        </div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">HIRING EMPLOYERS</h1>
        </div>
        <!-- <div class="box-body text-center virtual-event-cont">
            <a ng-repeat="e in exclusive_events" href="/cm/virtual-events/participant-details/@{{ e.project_id }}/virtual-room"  class="v-details">
              <img class="poster" src="@{{client_url}}/uploads/virtual-events/exclusive/@{{e.id}}/@{{e.poster}}" height="100">
              <div>
                @{{ e.event_title }}
              </div>
            </a>
        </div> -->

        <table class="table table-bordered">
          <thead>
            <tr class="bg-primary">
              <th>Company</th>
              <th>Event ID</th>
              <th>Event Title</th>
              <th>Start</th>
              <th>End</th>
              <th>Applicants</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="e in exclusive_events">
              <td>@{{ e.company_name }}</td>
              <td>
                <a href="/cm/virtual-events/participant-details/@{{ e.project_id }}/virtual-room" target="_blank">@{{ e.event_id }}</a>
              </td>
              <td>@{{ e.event_title }}</td>
              <td>@{{ e.start_date }}</td>
              <td>@{{ e.end_date }}</td>
              <td><strong>@{{ e.applicants }}</strong></td>
              <td>@{{ e.event_status }}</td>
            </tr>
            <tr ng-if="exclusive_events.length == 0">
              <td colspan="5" class="text-center">No records found</td>
            </tr>
          </tbody>
        </table>
    </div>
  </section>
</div>
@endsection