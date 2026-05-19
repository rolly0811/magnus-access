@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Virtual Events
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Virtual Events</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="virtualEventCtrl">
    <div class="form-group">
        <div class="row">
            <div class="col-sm-3">
                <select class="form-control input-sm" 
                    ng-model="search.year_range" 
                    ng-options="y as y for y in years">
                </select>
            </div>
            <div class="col-sm-6">
                <div class="btn-group">
                    <div class="btn btn-sm" 
                        ng-class="search.status == 'on-going' ? 'btn-primary' : 'btn-default'"
                        ng-click="search.status = 'on-going'">On-Going</div>
                    <div class="btn btn-sm" 
                        ng-class="search.status == 'coming soon' ? 'btn-primary' : 'btn-default'"
                        ng-click="search.status = 'coming soon'">Upcoming</div>
                    <div class="btn btn-sm" 
                        ng-class="search.status == 'expired' ? 'btn-primary' : 'btn-default'"
                        ng-click="search.status = 'expired'">Expired</div>
                    <div class="btn btn-sm" 
                        ng-class="search.status == '' ? 'btn-primary' : 'btn-default'"
                        ng-click="search.status = ''">All</div>
                </div>
            </div>
        </div>
    </div>
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Mega Job Fair</h1>
        </div>
        <div class="box-body">
            <div class="form-group text-right">
                <a href="/virtual-events/mega/details" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add Event
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width:1700px;">
                    <thead>
                        <tr class="bg-blue">
                            <th>Approved</th>
                            <th>Published</th>
                            <th>Event ID</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Duration</th>
                            <th>F2F Attendees</th>
                            <th colspan="7">Banner</th>
                            <th>Rotating Text</th>
                            <th>Action</th>
                        </tr>
                        <tr class="text-sm bg-gray text-sm">
                            <th colspan="8"></th>
                            <th class="text-center" style="width:110px;">Top Right</th>
                            <th class="text-center" style="width:110px;">Top Middle</th>
                            <th class="text-center" style="width:110px;">Top Left</th>
                            <th class="text-center" style="width:110px;">Left Sidebar</th>
                            <th class="text-center" style="width:110px;">Major Sponsor</th>
                            <th class="text-center" style="width:110px;">Minor Sponsor</th>
                            <th class="text-center" style="width:110px;">Exhibitors</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="(idx, e) in mega_events | filter:search">
                            <td class="text-center">
                                <button class="btn btn-xs" 
                                    ng-class="e.approved == 1 ? 'btn-primary' : 'btn-default'"
                                    ng-click="approveEvent(e.idx, e, 1)">
                                    <i class="fa fa-check"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs" 
                                    ng-class="e.published == 1 ? 'btn-primary' : 'btn-default'"
                                    ng-click="publishEvent(e.idx, e, 1)">
                                    <i class="fa fa-check"></i>
                                </button>
                            </td>
                            <td><a target="_blank" href="/virtual-events/participants/@{{ e.id }}">@{{ e.event_id }}</a></td>
                            <td>@{{ e.event_title }}</td>
                            <td>@{{ e.status }}</td>
                            <td>@{{ e.start_date }}</td>
                            <td>@{{ e.end_date }}</td>
                            <td>@{{ e.duration }}</td>
                            <td>
                                <a href="/virtual-events/@{{ e.id }}/f2f-attendees">View</a>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Left', e.banner_top_left)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Center',e.banner_top_center)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Right', e.banner_top_right)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Right Poster', e.banner_right)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Major Sponsor', e.banner_major_sponsor)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Minor Sponsor',e.banner_minor_sponsor)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Exhibitor', e.banner_exhibitor)">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td>
                                <span title="@{{ e.rotating_text }}">@{{ e.rotating_text.length > 20 ? e.rotating_text.substring(0, 20) + '...' : e.rotating_text }}</span>
                            </td>
                            <td>
                                <a href="/virtual-events/mega/details/@{{ e.id }}" 
                                class="btn btn-xs btn-warning"><i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-xs btn-danger" 
                                ng-click="deleteEvent(idx, e)">
                                <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Exclusive Job Fair</h1>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width:1700px;">
                    <thead>
                        <tr class="bg-blue">
                            <th>Approved</th>
                            <th>Published</th>
                            <th>Company</th>
                            <th>Event ID</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Duration</th>
                            <th colspan="7">Banner</th>
                            <th>Rotating Text</th>
                            <th>Action</th>
                        </tr>
                        <tr class="text-sm bg-gray text-sm">
                            <th colspan="9"></th>
                            <th class="text-center" style="width:110px;">Top Right</th>
                            <th class="text-center" style="width:110px;">Top Middle</th>
                            <th class="text-center" style="width:110px;">Top Left</th>
                            <th class="text-center" style="width:110px;">Left Sidebar</th>
                            <th class="text-center" style="width:110px;">Major Sponsor</th>
                            <th class="text-center" style="width:110px;">Minor Sponsor</th>
                            <th class="text-center" style="width:110px;">Exhibitors</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="(idx, e) in exclusive_events | filter:search">
                            <td class="text-center">
                                <button class="btn btn-xs" 
                                    ng-class="e.approved == 1 ? 'btn-primary' : 'btn-default'"
                                    ng-click="approveEvent(e.idx, e, 2)">
                                    <i class="fa fa-check"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs" 
                                    ng-class="e.published == 1 ? 'btn-primary' : 'btn-default'"
                                    ng-click="publishEvent(e.idx, e, 2)">
                                    <i class="fa fa-check"></i>
                                </button>
                            </td>
                            <td>@{{ e.company_name }}</td>
                            <td><a target="_blank" href="/virtual-events/exclusive/@{{ e.project_id }}">@{{ e.event_id }}</a></td>
                            <td>@{{ e.event_title }}</td>
                            <td>@{{ e.status }}</td>
                            <td>@{{ e.start_date }}</td>
                            <td>@{{ e.end_date }}</td>
                            <td>@{{ e.duration }}</td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Left', e.banner_top_left, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Center',e.banner_top_center, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Top Right', e.banner_top_right, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Right Poster', e.banner_right, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Major Sponsor', e.banner_major_sponsor, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Minor Sponsor',e.banner_minor_sponsor, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-xs btn-default btn-block" 
                                ng-click="viewImage(e.id, 'Exhibitor', e.banner_exhibitor, 'exclusive')">
                                <i class="fa fa-image"></i> View
                                </button>
                            </td>
                            <td>
                                <span title="@{{ e.rotating_text }}">@{{ e.rotating_text.length > 20 ? e.rotating_text.substring(0, 20) + '...' : e.rotating_text }}</span>
                            </td>
                            <td>
                                <a href="/virtual-events/exclusive/details/@{{ e.id }}" 
                                class="btn btn-xs btn-warning"><i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-xs btn-danger" 
                                ng-click="deleteEvent(idx, e)">
                                <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

  <!-- Modal -->
<div id="modalBanner" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">@{{ banner.title }}</h4>
      </div>
      <div class="modal-body text-center">
        <img src="@{{ banner.image }}" alt="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
</section>
@endsection