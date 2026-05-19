@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Employer Registrations
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Employer Registrations</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="employerCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-8"></div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="text" class="form-control input-sm" placeholder="Search Keyword" ng-model="search">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width: 1500px;">
                    <tr class="bg-blue">
                        <th>Date of Entry</th>
                        <th>Company</th>
                        <th>Office Address</th>
                        <th>Contact Person</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Mobile</th>
                        <th>Landline</th>
                        <th>Ext</th>
                        <th>Email</th>
                        <th>Remarks</th>
                        <th>Registered In</th>
                        <th>IP Address</th>
                        <th>Delete</th>
                    </tr>
                    <tr ng-repeat="(idx, e) in employers | filter:search">
                        <td>@{{ convertToDate(e.created_at) | date: 'MM/dd/yyyy hh:mm a' }}</td>
                        <td>@{{ e.company }}</td>
                        <td>@{{ e.office_address }}</td>
                        <td>@{{ e.contact_person }}</td>
                        <td>@{{ e.department }}</td>
                        <td>@{{ e.position }}</td>
                        <td>@{{ e.mobile }}</td>
                        <td>@{{ e.landline }}</td>
                        <td>@{{ e.ext }}</td>
                        <td>@{{ e.email }}</td>
                        <td>
                            <a class="btn btn-xs btn-default" ng-click="viewRemarks(idx, e)" ng-if="!e.remarks">
                                <i class="fa fa-plus"></i> Add Remarks
                            </a>
                            <a title="@{{ e.remarks }}" class="pointer"  ng-click="viewRemarks(idx, e)" ng-if="e.remarks">
                                @{{ e.remarks.length > 20 ? e.remarks.substring(0, 20) + "..." : e.remarks }}
                            </a>
                        </td>
                        <td>@{{ e.registered_in }}</td>
                        <td>@{{ e.ip_address }}</td>
                        <td>
                            <button class="btn btn-xs btn-danger" ng-click="deleteEmployer(e)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div id="modalRemarks" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">@{{ employer.company }}</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Remarks</label>
                    <textarea class="form-control input-sm" ng-model="employer.remarks"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="updateRemarks()">
                    <i class="fa fa-check"></i> Submit
                </button>
            </div>
            </div>

        </div>
    </div>
</section>
@endsection