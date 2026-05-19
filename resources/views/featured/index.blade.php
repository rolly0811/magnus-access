@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Featured Companies
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Featured Companies</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="featuredCompanyList">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="box-title">Companies</h1>
                </div>
                <div class="col-sm-4">
                    <div class="btn-group pull-right">
                        <button class="btn btn-sm" 
                            ng-class="status == 'all' ? 'btn-primary' : 'btn-default'"
                            ng-click="filterResults('all')">
                            <i class="fa fa-spinner fa-spin" ng-if="loading && status == 'all'"></i> All
                        </button>
                        <button class="btn btn-sm" 
                            ng-class="status == 'active' ? 'btn-primary' : 'btn-default'"
                            ng-click="filterResults('active')">
                            <i class="fa fa-spinner fa-spin" ng-if="loading && status == 'active'"></i> Active
                        </button>
                        <button class="btn btn-sm" 
                            ng-class="status == 'expired' ? 'btn-primary' : 'btn-default'"
                            ng-click="filterResults('expired')">
                            <i class="fa fa-spinner fa-spin" ng-if="loading && status == 'expired'"></i> Expired
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-3">
                    <input type="text" class="form-control input-sm" placeholder="Search Company" ng-model="search.company_name">
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <input type="text" 
                            class="form-control input-sm" 
                            placeholder="Enter Job Title" 
                            ng-model="search.job_title" />
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <input type="text" 
                            class="form-control input-sm" 
                            placeholder="Enter Job Description" 
                            ng-model="search.job_description" />
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <input type="text" 
                            class="form-control input-sm" 
                            placeholder="Enter Qualifications" 
                            ng-model="search.qualifications" />
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr class="bg-blue">
                        <th>Company</th>
                        <th>Subscription</th>
                        <th>Duration</th>
                        <th>Allowed Titles</th>
                        <th>No. of Applications</th>
                        <th>Status</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="f in featured|filter:search|limitTo:items:offset">
                        <td>@{{ f.company_name }}</td>
                        <td>@{{ f.subscription }}</td>
                        <td>@{{ f.subscription_duration }}</td>
                        <td><a href="/featured-companies/@{{ f.id }}">@{{ f.job_vacancy_count }}/@{{ f.allowed_titles }}</a></td>
                        <td><a class="pointer" ng-click="viewApplications()">@{{ f.application_count }}</a></td>
                        <td>@{{ f.project_status_text }}</td>
                        <td>
                            <a href="/featured-companies/@{{ f.id }}" class="btn btn-xs btn-default btn-block">
                                <i class="fa fa-newspaper-o"></i> View
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="row">
				<div class="col-sm-7">
					<label><span class="text-blue">@{{ (featured|filter:search).length }} Results</span> | Page @{{ page  }} out of @{{ Math.ceil((featured|filter:search).length / items) }}</label>
				</div>
				<div class="col-sm-5 text-right">
					<div class="btn-group">
						<button class="btn btn-sm btn-default" 
							ng-disabled="page == 1"
							ng-click="goToPage(1)"><i class="fa fa-fast-backward"></i> First</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page == 1"
							ng-click="paginate(-1)"><i class="fa fa-step-backward"></i> Previous</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page >= Math.ceil((featured|filter:search).length / items)"
							ng-click="paginate(1)"><i class="fa fa-step-forward"></i> Next</button>
						<button class="btn btn-sm btn-default" 
							ng-disabled="page >= Math.ceil((featured|filter:search).length / items)"
							ng-click="goToPage(Math.ceil((featured|filter:search).length / items))"><i class="fa fa-fast-forward"></i> Last</button>
					</div>
				</div>
			</div>
        </div>
    </div>
	@include('featured.modals')
</section>
@endsection