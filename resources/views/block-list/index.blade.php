@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Block List
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Block List</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="blockListCtrl">
	<div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Blocked IP Address</h1>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input type="text" ng-model="search" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <div class="form-group">
                                <button class="btn btn-sm btn-default" ng-click="addBlockList()"><i class="fa fa-plus"></i> Add</button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered">
                        <tr class="bg-blue">
                            <th>IP</th>
                            <th>Blocked By</th>
                            <th>Date</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                        <tr ng-repeat="b in blocks">
                            <td>@{{ b.ip_address }}</td>
                            <td>@{{ b.added_by }}</td>
                            <td>@{{ b.created_at }}</td>
                            <td>@{{ b.remarks }}</td>
                            <td>
                                <button class="btn btn-xs btn-primary" ng-click="edit(b)">
                                    <i class="fa fa-edit"></i>
                                </button>
                                <button class="btn btn-xs btn-danger" ng-click="delete(b)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-block" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Details</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">IP Address</label>
                    <input ng-model="details.ip_address" type="text" placeholder="Enter IP Address" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Remarks</label>
                    <textarea ng-model="details.remarks" placeholder="Enter IP Address" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="saveBlockList()" ng-disabled="!details.ip_address">
                    <i class="fa fa-check"></i> Save
                </button>
            </div>
            </div>

        </div>
    </div>
</section>
@endsection