@extends('layouts.admin')
@section('content')
<div ng-controller="editEventController">
  <section class="content-header">
    <h1>
      Edit Event
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li><a href="/events/list"><i class="fa fa-calendar"></i> Events</a></li>
      <li class="active">Add</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content container-fluid">
    <div class="row">
      <div class="col-md-8">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h1 class="box-title">
              Event Details
            </h1>
          </div>
          <div class="box-body">
            <form action="" method="post" id="frmEvent" name="frmEvent">
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Category</label>
                    <select class="form-control input-sm" ng-model="event.category_id" ng-options="c.id as c.description for c in categories"></select>
                  </div>
                </div>
                <div class="col-sm-6" ng-if="event.category_id == 2">
                  <div class="form-group">
                    <label for="">Company</label>
                    <select name="company" class="form-control input-sm" ng-options="c.id as c.company_name for c in companies" ng-model="event.company_id"></select>
                  </div>
                </div>
              </div>
              <div class="form-group text-center" ng-if="event.category_id != 2">
                <div style="background : #eeeeee;" class="pointer" ng-click="openImagePicker()">
                  <img src="@{{ event.banner ? '/uploads/events/' + event.id + '/' + event.banner : '/images/no-image.png' }}" alt="" id="banner-img" style="max-width: 100%; max-height : 300px;">
                </div>
                <input style="display:none;" type="file" id="banner" file-model="banner">
              </div>
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Event ID</label>
                    <input type="text" class="form-control input-sm" ng-model="event.event_id" required>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Title</label>
                    <input type="text" class="form-control input-sm" ng-model="event.title" required>
                  </div>
                </div>
              </div>
              
              <section class="row">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="">Start Time</label>
                    <input type="time" ng-model="event.time_from" class="form-control input-sm">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label for="">End Time</label>
                    <input type="time" ng-model="event.time_to" class="form-control input-sm">
                  </div>
                </div>
              </section>
              <section class="row">
                <div class="col-sm-12">
                  <label for="">Dates</label>
                  <div class="row">
                    <div class="col-sm-3" ng-repeat="(idx, d) in event.dates">
                      <div class="form-group">
                        <div class="input-group">
                          <input type="date" class="form-control input-sm" ng-model="d.date">
                          <div class="input-group-btn">
                            <button ng-disabled="idx == 0" type="button" class="btn btn-sm btn-danger" ng-click="removeDate(idx)"><i class="fa fa-close"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-group">
                        <button type="button" class="btn btn-sm btn-default" ng-click="addDate()">
                          <i class="fa fa-plus"></i> Add Date
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <div class="form-group">
                <label for="">Location</label>
                <textarea rows="3" class="form-control input-sm" name="location" ng-model="event.location" required></textarea>
              </div>
              <div class="form-group">
                <label for="">Description</label>
                <textarea rows="3" class="form-control input-sm ng-editor" name="description" ng-model="event.description"></textarea>
              </div>
              <div class="form-group">
                <label for="">Status</label>
                <select class="form-control input-sm" name="status" required ng-model="event.status">
                  <option value="Coming Soon">Coming Soon</option>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              </div>

              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Added By</label>
                    <div class="form-control input-sm" readonly>{{ Auth::user()->name }}</div>
                  </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                      <label for="">Date</label>
                      <div class="form-control input-sm" readonly>{{ date('F d, Y h:i A') }}</div>
                    </div>
                  </div>
              </div>
            </form>
          </div>
          <div class="box-footer text-right">
            <button type="button" class="btn btn-primary" ng-click="updateEvent()" ng-disabled="!frmEvent.$valid">
              <i class="fa fa-check"></i> Submit
            </button>
          </div>

        </div>
      </div>
    </div>
  </section>
  <div id="datepicker" class="modal fade" role="dialog">
    <div class="modal-dialog modal-sm">

      <!-- Modal content-->
      <div class="modal-content">
          <div class="modal-body">
              <div class="form-group">
                  <label for="">Select Date</label>
              </div>
              <div uib-datepicker ng-model="date" class="well well-sm" readonly datepicker-options="{showWeeks: false, minDate : base}"></div>
              <button type="button" class="btn btn-primary btn-sm btn-block" ng-click="selectDate(date)"><i class="fa fa-check"></i> Select</button>
          </div>
      </div>

    </div>
  </div>
</div>
@endsection