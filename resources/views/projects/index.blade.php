@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Projects List
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Project List</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="projectListController">
	<div class="box box-primary">
		<div class="box-body">
			<ul class="nav nav-tabs">
				<li class="active"><a data-toggle="tab" href="#requests" ng-click="viewProjectRequests()"><i class="fa fa-clock-o"></i> Requests</a></li>
				<li><a data-toggle="tab" href="#approved" ng-click="viewApprovedProjects()"><i class="fa fa-book"></i> Approved</a></li>
				<li><a data-toggle="tab" href="#cancelled" ng-click="viewCancelledProjects()"><i class="fa fa-ban"></i>  Cancelled</a></li>
				<li><a data-toggle="tab" href="#activated" ng-click="viewActivatedProjects()"><i class="fa fa-check"></i>  Activated</a></li>
				<li><a data-toggle="tab" href="#with_soa" ng-click="viewProjectsWithSoa()"><i class="fa fa-file-pdf-o"></i>  SOA Created</a></li>
				<li><a data-toggle="tab" href="#collected" ng-click="viewProjectsWithCollection()"><i class="fa fa-money"></i>  Collected</a></li>
				<li><a data-toggle="tab" href="#all" ng-click="viewAllProjects()"><i class="fa fa-bars"></i>  All</a></li>
			</ul>
			<div class="tab-content">
				<div id="requests" class="tab-pane fade in active padding-10 bordered no-border-top">
					@include('projects.partials.requests')
				</div>
				<div id="approved" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.approved')
				</div>
				<div id="cancelled" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.cancelled')
				</div>
				<div id="activated" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.activated')
				</div>
				<div id="with_soa" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.withsoa')
				</div>
				<div id="collected" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.collected')
				</div>
				<div id="all" class="tab-pane fade in padding-10 bordered no-border-top">
					@include('projects.partials.all')
				</div>
			</div>
		</div>
	</div>
	<input style="display:none;" type="file" 
                accept="application/pdf"
                id="signed-quotation-file" 
                file-model="quotation.file">
	@include('projects.modals')
</section>
@endsection