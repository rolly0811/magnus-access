@extends('layouts.admin')
@section('content')
<div ng-controller="eventListController">
  <section class="content-header">
    <h1>
      Events
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content container-fluid">
    <div class="box box-default">
        <div class="box-body">
            <label for="">Filter Events</label>
            <div class="row">
                <div class="col-sm-11">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <select class="form-control input-sm" ng-options="c.id as c.description for c in categories" ng-model="search.category_id">
                                </select>
                                <small class="text-blue">Category</small>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" placeholder="Company" class="form-control input-sm" ng-model="search.company_name">
                                <small class="text-blue">Company</small>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <input type="text" placeholder="Event ID" class="form-control input-sm" ng-model="search.event_id">
                                <small class="text-blue">Event ID</small>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <select class="form-control input-sm" ng-options="s.id as s.description for s in status" ng-model="search.status">
                                </select>
                                <small class="text-blue">Status</small>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </div>

    <div class="box box-primary">
        <div class="box-body">
            <div class="form-group text-right">
                <a href="/events/add" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Create New Event
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered text-sm">
                    <thead>
                        <tr class="bg-blue">
                            <th class="text-center">Banner</th>
                            <th>Company</th>
                            <th>Category</th>
                            <th>Event ID</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Event Creation Date</th>
                            <th>Added By</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="e in events | filter:search">
                            <td>
                                <div style="height: 25px; overflow:hidden;" class="text-center">
                                    <img ng-if="e.category_id != 2" src="/uploads/events/@{{ e.id + '/' + e.banner }}" height="50" alt="">
                                    <img ng-if="e.category_id == 2" src="/uploads/companies/@{{ e.company_id + '/' + e.logo }}" height="50" alt="">
                                </div>
                            </td>
                            <td>
                                @{{ e.company_name ? e.company_name : 'Magnus Eventus Inc.' }}
                            </td>
                            <td>
                                @{{ e.category }}
                            </td>
                            <td>
                                @{{ e.event_id }}
                            </td>
                            <td>
                                @{{ e.title }}
                            </td>
                            <td>
                                @{{ e.dates.replace(',', ', ') }}
                            </td>
                            <td>
                                @{{ e.time_from }} - @{{ e.time_to }}
                            </td>
                            <td>
                                @{{ e.location }}
                            </td>
                            <td>
                                @{{ e.status }}
                            </td>
                            <td>
                                @{{ e.created_at }}
                            </td>
                            <td>
                                @{{ e.added_by }}
                            </td>
                            <td>
                                <a href="/events/edit/@{{ e.id }}" class="btn btn-xs btn-warning">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-xs btn-danger" ng-click="deleteEvent(e)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="events.length == 0">
                            <td colspan="13">
                                No Records Found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </section>
</div>
@endsection