@extends('layouts.admin')
@section('content')
<div ng-controller="featuredCompanyDetails">
    <section class="content-header">
    <h1>
        Featured Company Details
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
        <li><a href="/featured-companies">Featured Companies</a></li>
        <li class="active">Featured Companies</li>
    </ol>
    </section>
    <section class="content container-fluid">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Company Info</h1>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-7">
                        <table class="table table-bordered">
                            <tr>
                                <td colspan="2">
                                    <table>
                                    <tr>
                                        <td>
                                            <img src="/uploads/companies/@{{ featured.details.company_id }}/@{{ featured.details.logo }}" width="120" class="mr-15">
                                        </td>
                                        <td>
                                            <div><label class="text-blue text-uppercase text-lg">@{{ featured.details.company_name }}</label></div>
                                            <div>@{{ featured.details.office_address }}</div>
                                        </td>
                                    </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <div class="form-group"><label>Company Profile</label></div>
                                    <div style="max-height:150px; overflow-y: auto;">
                                    <div ng-bind-html="featured.details.company_profile"></div>
                                    </div>
                                </td>
                            </tr>
                            <tr ng-if="featured.details.special_instruction">
                                <td colspan="2">
                                    <div class="form-group"><label>Special Instruction Remarks</label></div>
                                    <div style="max-height:200px; overflow-y: auto;">
                                    <div ng-bind-html="featured.details.special_instruction"></div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-horizontal">
                            <div class="form-group">
                                <label class="control-label col-sm-3">Project Status</label>
                                <div class="col-sm-6">
                                    <div class="form-control input-sm" ng-class="featured.details.project_status == 1 ? 'bg-yellow' : (featured.details.project_status == 2 ? 'bg-green' : 'bg-red')">
                                        @{{ project_status[featured.details.project_status] }}
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-sm-3 col-xs-6">Subscription</label>
                                <div class="col-sm-9 col-xs-6">
                                    <div class="row text-center">
                                        <div class="col-sm-4">
                                            <div class="form-control input-sm" readonly>@{{ dateFormat(featured.details.subscription_start) }}</div>
                                            <small>Start</small>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-control input-sm" readonly>@{{ dateFormat(featured.details.subscription_end) }}</div>
                                            <small>End</small>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control input-sm text-center" readonly ng-model="featured.details.subscription_duration">
                                            <small>Duration (days)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="" class="control-label col-sm-3 col-xs-6">Job Titles</label>
                                <div class="col-sm-9 col-xs-6">
                                    <div class="row text-center">
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control input-sm text-center" readonly ng-model="featured.details.allowed_titles" />
                                            <small>Allowed</small>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control input-sm text-center" readonly ng-model="featured.details.additional_title" />
                                            <small>Additional</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Job Vacancies</h1>
            </div>
            <div class="box-body">
                <div class="form-group text-right">
                    <button class="btn btn-default btn-sm" ng-click="addJobVacany()" 
                        ng-disabled="(featured.details.allowed_titles + featured.details.additional_title) <= featured.job_vacancies.length">
                        <i class="fa fa-plus"></i> Add Job Title
                    </button>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr class="bg-blue">
                            <th>Job Title</th>
                            <th>Job Vacancies</th>
                            <th>Job Description</th>
                            <th>Qualifications</th>
                            <th>Compensation and Benefit</th>
                            <th>Subscription Period</th>
                            <th>Applications Received</th>
                            <th>Status</th>
                            <th style="width:80px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="v in featured.job_vacancies">
                            <td>@{{ v.job_title }}</td>
                            <td>
                                @{{ v.job_vacancies }}
                            </td>
                            <td>
                                <button class="btn btn-xs btn-default" ng-click="viewDescription(v)">
                                    <i class="fa fa-info-circle"></i> View Description
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-xs btn-default" ng-click="viewQualifications(v)">
                                    <i class="fa fa-info-circle"></i> View Qualifications
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-xs btn-default" ng-click="viewCompensation(v)" ng-if="v.compensation">
                                    <i class="fa fa-info-circle"></i> View Compensation
                                </button>
                            </td>
                            <td>
                                @{{ dateFormat(featured.details.subscription_start) }} - @{{ dateFormat(featured.details.subscription_end) }}
                            </td>
                            <td class="text-center">
                                <a class="btn btn-xs btn-primary" ng-click="viewApplications(v)">@{{ v.applications }}</a>
                            </td>
                            <td>
                                <span class="badge" ng-class="v.status == 1 ? 'bg-green' : 'bg-red'">@{{ v.status == 1 ? 'Open' : 'Closed' }}</span>
                            </td>
                            <td>
                                <button class="btn btn-xs btn-warning" ng-click="editJobVacancy(v)"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-xs btn-danger" ng-click="deleteJobVacancy(v)"><i class="fa fa-close"></i></button>
                            </td>
                        </tr>
                        <tr ng-if="featured.job_vacancies.length == 0 || featured.job_vacancies == undefined">
                            <td colspan="5">No Records Found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @include('featured.modals')
    </section>
</div>
@endsection