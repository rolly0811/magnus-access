@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="applicantStatusController">
	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Applicants</h1>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="text" placeholder="search" class="form-control input-sm" ng-model="search">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width: 1300px;">
                    <thead>
                        <tr class="bg-blue">
                            <th>CM</th>
                            <th>Event ID</th>
                            <th>Event Title</th>
                            <th>Company</th>
                            <th>Job Vacancy</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Progress</th>
                            <th>Final Status</th>
                            <th>Date Hired</th>
                            <th style="width: 185px;">Links</th>
                            @if(Auth::user()->account_type == 'admin')
                            <th>Delete</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="(idx, a) in applicants  | filter:search | limitTo:items:offset track by $index">
                            <td></td>
                            <td>@{{ a.event_id }}</td>
                            <td>@{{ a.event_title }}</td>
                            <td>@{{ a.company_name }}</td>
                            <td>@{{ a.job_title }}</td>
                            <td>@{{ a.name }}</td>
                            <td>@{{ a.email }}</td>
                            <td>@{{ a.contact_no }}</td>
                            <td>@{{ a.progress }}</td>
                            <td>@{{ a.final_status }}</td>
                            <td>@{{ a.date_hired }}</td>
                            <td>
                                <a target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.applicant_id }}" class="btn btn-xs btn-danger">
                                    <i class="fa fa-file-pdf-o"></i> Resume
                                </a>
                                <a target="_blank" href="https://magnusjobfair.com/pdf/applicant-nsrp/@{{ a.applicant_id }}" class="btn btn-xs btn-warning">
                                    <i class="fa fa-file-pdf-o"></i> NSRP
                                </a>
                                <a target="_blank" href="/cm/applicants/@{{ a.applicant_id }}/faq" class="btn btn-xs btn-default">
                                    <i class="fa fa-file-pdf-o"></i> FAQ
                                </a>
                            </td>
                            @if(Auth::user()->account_type == 'admin')
                            <td>
                                <button class="btn btn-xs btn-danger" ng-click="deleteApplication(idx, a)">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                            @endif
                        </tr>
                    </tbody>
                    <tfoot ng-if="Math.ceil((applicants|filter:search).length / items) > 1">
                        <tr>
                            <td colspan="12">
                                <div class="btn-group pull-right">
                                    <button class="btn btn-sm btn-default" ng-click="goToPage(1)" ng-disabled="page == 1">
                                        <i class="fa fa-fast-backward"></i> First
                                    </button>
                                    <button class="btn btn-sm btn-default" ng-click="paginate(-1)" ng-disabled="page == 1">
                                        <i class="fa fa-backward"></i> Prev
                                    </button>
                                    <button class="btn btn-sm btn-default" ng-click="paginate(1)"
                                        ng-disabled="page >= Math.ceil((applicants|filter:search).length / items)">
                                        Next <i class="fa fa-forward"></i>
                                    </button>
                                    <button class="btn btn-sm btn-default" ng-click="goToPage(Math.ceil((applicants|filter.search).length / items))"
                                        ng-disabled="page >= goToPage(Math.ceil((applicants|filter.search).length / items))">
                                        Last <i class="fa fa-fast-forward"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection