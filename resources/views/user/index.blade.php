@extends('layouts.admin')
@section('content')
<div ng-controller="userCtrl">
  <section class="content-header">
    <h1>
      User Account Management
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li><a href="/events/list"><i class="fa fa-user"></i> Users</a></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content container-fluid">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h1 class="box-title">List of Users</h1>
      </div>
      <div class="box-body">
        <div class="form-group text-right">
          <button class="btn btn-sm btn-default" ng-click="addUser()">
            <i class="fa fa-plus"></i> Add
          </button>
        </div>
        <table class="table table-bordered">
          <tr class="bg-blue">
            <th>Name</th>
            <th>Email</th>
            <th>Contact Number</th>
            <th>Account Type</th>
            <th>Status</th>
            <th style="width:120px;">Action</th>
          </tr>
          <tr ng-repeat="(idx, u) in users | limitTo:items:offset">
            <td>@{{ u.name }}</td>
            <td>@{{ u.email }}</td>
            <td>@{{ u.contact_no }}</td>
            <td>@{{ u.account_type }}</td>
            <td>@{{ u.status }}</td>
            <td>
              <button class="btn btn-xs btn-default" title="Reset Password" ng-click="resetPassword(u)">
                <i class="fa fa-refresh"></i>
              </button>
              <button class="btn btn-xs btn-primary" ng-click="editUser(idx, u)">
                <i class="fa fa-edit"></i>
              </button>
              <button class="btn btn-xs btn-danger" ng-click="deleteUser(idx, u)">
                <i class="fa fa-close"></i>
              </button>
              <button class="btn btn-xs" ng-class="u.status == 'Active' ? 'btn-default' : 'btn-warning'" 
                ng-click="lockUser(idx, u)">
                <i class="fa" ng-class="u.status == 'Deactivated' ? 'fa-unlock' : 'fa-lock'"></i>
              </button>
            </td>
          </tr>
        </table>
        <br>
        <div class="text-right">
          <div class="btn-group">
            <button class="btn btn-sm btn-default" ng-click="goToPage(1)"
              ng-disabled="page <= 1">
              <i class="fa fa-fast-backward"></i> First
            </button>
            <button class="btn btn-sm btn-default" ng-click="paginate(-1)"
              ng-disabled="page <= 1">
              <i class="fa fa-backward"></i> Prev
            </button>
            <button class="btn btn-sm btn-default" 
              ng-disabled="page >= Math.ceil(users.length / items)"
              ng-click="paginate(1)">
              <i class="fa fa-forward"></i> Next
            </button>
            <button class="btn btn-sm btn-default" 
              ng-disabled="page >= Math.ceil(users.length / items)"
              ng-click="goToPage(Math.ceil(users.length / items))">
              <i class="fa fa-fast-forward"></i> Last
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal -->
  <div id="userModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">User Details</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Name*</label>
            <input type="text" class="form-control input-sm" placeholder="Enter Name" ng-model="user.name">
          </div>
          <div class="form-group">
            <label for="">Email*</label>
            <input type="email" class="form-control input-sm" placeholder="Enter Email" ng-model="user.email">
          </div>
          <div class="form-group">
            <label for="">Contact Number</label>
            <input type="text" class="form-control input-sm" placeholder="Enter Contact Number" ng-model="user.contact_no">
          </div>
          <div class="form-group">
            <label for="">Account Type*</label>
            <select ng-model="user.account_type" 
              ng-options="t as t for t in ['admin', 'handler', 'finance', 'career-manager', 'marketing', 'user-database']" 
              class="form-control input-sm"></select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-sm btn-primary" ng-click="saveUser()">
            <i class="fa fa-check"></i> Save
          </button>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection