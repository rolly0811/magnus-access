@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="posterAddCtrl">
    <div class="row">
        <div class="col-sm-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Add Poster</h1>
                </div>
                <div class="box-body">
                    <form id="posterForm" name="posterForm" action="" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="">Page</label>
                            <select class="form-control input-sm"name="page" required>
                                <option value="event-hall">Event Hall (480x300)</option>
                                <option value="profile">Event Hall</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Redirection Page</label>
                            <input type="text" class="form-control input-sm" name="redirection_link">
                        </div>
                        <div class="form-group">
                            <label for="">Poster Image</label>
                            <input type="file" class="form-control input-sm" 
                                name="poster" 
                                accept="image/*" 
                                required>
                        </div>
                        {{ csrf_field() }}
                    </form>
                </div>
                <div class="box-footer">
                    <button class="btn btn-primary" ng-click="submitForm()">
                        <i class="fa fa-check"></i> Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection