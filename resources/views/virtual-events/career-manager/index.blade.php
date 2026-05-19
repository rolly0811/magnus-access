@extends('layouts.admin')
@section('content')
<div ng-controller="virtualEventMegacontroller">
  <!-- Main content -->
  <section class="content container-fluid">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">VIRTUAL MEGA JOB FAIR</h1>
        </div>
        <div class="box-body text-center virtual-event-cont">
            <a ng-repeat="e in events" href="/cm/virtual-events/@{{ e.id }}" class="v-details">
              <img class="poster" src="@{{client_url}}/uploads/virtual-events/mega/@{{e.id}}/@{{e.poster}}" height="100">
              <div>
                @{{ e.event_title }}
              </div>
            </a>
        </div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">VIRTUAL EXCLUSIVE JOB FAIR</h1>
        </div>
        <div class="box-body text-center virtual-event-cont">
            <a ng-repeat="e in exclusive_events" href="/cm/virtual-events/participant-details/@{{ e.project_id }}/virtual-room"  class="v-details">
              <img class="poster" src="@{{client_url}}/uploads/virtual-events/exclusive/@{{e.id}}/@{{e.poster}}" height="100">
              <div>
                @{{ e.event_title }}
              </div>
            </a>
        </div>
    </div>
  </section>
</div>
@endsection