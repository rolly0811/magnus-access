@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Companies
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Companies</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="companyListController">
	<div class="box box-primary">
		<div class="box-header with-border">
			<h1 class="box-title">Company List</h1>
		</div>
		<div class="box-body">
			<div class="row">
				<div class="col-sm-9">
					<div class="row">
						<div class="col-sm-4">
							<div class="form-group">
								<input class="form-control input-sm" ng-model="search.company_name" placeholder="Search Company"/>
							</div>
						</div>
						<!-- <div class="col-sm-2">
							<input class="form-control input-sm" ng-model="search.company_name"/>
						</div>
						<div class="col-sm-2">
							<input class="form-control input-sm" ng-model="search.company_name"/>
						</div>
						<div class="col-sm-2">
							<input class="form-control input-sm" ng-model="search.company_name"/>
						</div>
						<div class="col-sm-2">
							<input class="form-control input-sm" ng-model="search.company_name"/>
						</div>
						<div class="col-sm-2">
							<input class="form-control input-sm" ng-model="search.company_name"/>
						</div> -->
					</div>
				</div>
				@if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
				<div class="col-sm-6"></div>
				<div class="col-sm-6">
					<div class="form-group text-right">
						<a href="/companies/add" class="btn btn-primary btn-sm">
							<i class="fa fa-plus"></i> Add Company
						</a>
						@if(Auth::user()->account_type == 'admin')
						<a href="/companies/export" class="btn btn-success btn-sm">
							<i class="fa fa-file-excel-o"></i> Export Companies and Users
						</a>
						@endif
					</div>
				</div>
				@endif
			</div>
			<div class="table-responsive form-group">
				<table class="table table-bordered datatable">
					<thead>
						<tr class="bg-blue">
							<th>Company Name</th>
							<th>Active Users</th>
							<th>Date Registered</th>
							<th>Added By</th>
							<th>Handler/s</th>
							<th>Messages</th>
							<th>Finance Alert</th>
							@if(Auth::user()->account_type == 'admin')
							<th class="text-center">Status</th>
							<th>Action</th>
							@endif
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="c in companies|filter:search|limitTo:length:offset">
							<td>
								<a target="_blank" href="/companies/details?id=@{{ c.id }}"  title="@{{ c.company_name }}">
									@{{ c.company_name }}
								</a>
							</td>
							<td>@{{ c.active_users }}</td>
							<td>@{{ c.created_at | date:'MMM dd, yyyy' }}</td>
							<td>@{{ c.add_by }}</td>
							<td><a href="" class="btn btn-xs btn-default">View Details</a></td>
							<td><a href="" class="btn btn-xs btn-default"><i class="fa fa-envelope"></i> Messages</a></td>
							<td><a href="" class="btn btn-xs btn-default"><i class="fa fa-bell"></i> Notifications</a></td>
							@if(Auth::user()->account_type == 'admin')
							<td class="text-center"><span class="badge" ng-class="c.status == 'Operational' ? 'bg-green' : 'bg-red'">@{{ c.status }}</span></td>
							<td>
								<button class="btn btn-xs btn-danger" ng-click="deleteCompany(c)"><i class="fa fa-close"></i></button>
							</td>
							@endif
						</tr>
						<tr ng-if="(companies|filter:search).length == 0">
							<td colspan="{{ Auth::user()->account_type == 'admin' ? 9 : 7 }}">No Records Found.</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="row">
				<div class="col-sm-7">
					<label><span class="text-blue">@{{ (companies|filter:search).length }} Results</span> | Page @{{ page  }} out of @{{ Math.ceil((companies|filter:search).length / length) }}</label>
				</div>
				<div class="col-sm-5 text-right">
					<div class="btn-group">
						<button class="btn btn-sm btn-default" 
							ng-disabled="page == 1"
							ng-click="goToFirst()"><i class="fa fa-fast-backward"></i> First</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page == 1"
							ng-click="paginate(-1)"><i class="fa fa-step-backward"></i> Previous</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page >= Math.ceil((companies|filter:search).length / length)"
							ng-click="paginate(1)"><i class="fa fa-step-forward"></i> Next</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page >= Math.ceil((companies|filter:search).length / length)"
							ng-click="goToLast()"><i class="fa fa-fast-forward"></i> Last</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endSection