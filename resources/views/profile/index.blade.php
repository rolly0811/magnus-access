@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="profileCtrl">
    <div class="row">
        <div class="col-sm-6">
            <div class="box box-primary">
                <div class="box-header">
                    <h1 class="box-title">Profile</h1>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label for="">Name</label>
                        <input type="text" class="form-control input-sm" ng-model="user.name" readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="text" class="form-control input-sm" ng-model="user.account_type" readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Access Level</label>
                        <input type="text" class="form-control input-sm" ng-model="user.account_type" readonly>
                    </div>
                </div>
                <div class="box-footer">
                    <div class="text-right">
                        <button class="btn btn-sm btn-primary" ng-click="resetPassword()">
                            <i class="fa fa-lock"></i> Change Password
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="password-modal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Reset Password</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Current Password</label>
                    <input type="password" class="form-control input-sm" ng-model="password.password">
                </div>
                <div class="form-group">
                    <label for="">New Password</label>
                    <input type="password" class="form-control input-sm" ng-model="password.new_password">
                </div>
                <div class="form-group">
                    <label for="">Confirm New Password</label>
                    <input type="password" class="form-control input-sm" ng-model="password.password_confirmation">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-disabled="loading" ng-click="submitResetPassword()">
                    <i class="fa fa-check"></i> Submit
                </button>
            </div>
            </div>

        </div>
    </div>
</section>
@endsection