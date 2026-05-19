@extends('layouts.admin')
@section('content')
<div ng-controller="schoolUsersCtrl">
<section class="content-header">
  <h1>
    @{{ details.school_name }} (@{{ details.school_code }})
  </h1>
  <ol class="breadcrumb">
    <li><a href="/"><i class="fa fa-home"></i> Home</a></li>
    <li><a href="/schools">Schools</a></li>
    <li class="active">Users</li>
  </ol>
</section>
<section class="content container-fluid">
	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Users</h1>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="text" class="form-control input-sm" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="form-group text-right">
                        <button class="btn btn-sm btn-primary" ng-click="addUser()">
                            <i class="fa fa-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <tr class="bg-blue">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Registration Date</th>
                    <th>Activation Link</th>
                    <th>Reset Password</th>
                    <th>Action</th>
                </tr>
                <tr ng-repeat="(idx, u) in users">
                    <td>@{{ u.name }}</td>
                    <td>@{{ u.email }}</td>
                    <td>@{{ u.status }}</td>
                    <td>@{{ u.created_at }}</td>
                    <td>
                        <button class="btn btn-xs btn-default" ng-click="copyLink(u)">
                            <i class="fa fa-copy"></i> Copy to Clipboard
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-xs btn-default" ng-click="copyLinkReset(u)">
                            <i class="fa fa-copy"></i> Copy to Clipboard
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-xs btn-primary" ng-click="editUser(idx, u)">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-xs btn-danger" ng-click="deleteUser(idx, u)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div id="modalUser" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">User Details</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control input-sm" ng-model="user.name" placeholder="Name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control input-sm" ng-model="user.email" placeholder="Email">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-click="saveUser()" ng-disabled="saving_user">
                        <i class="fa fa-check"></i> Save User
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection