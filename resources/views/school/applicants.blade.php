@extends('layouts.admin')
@section('content')
<div ng-controller="schoolApplicantCtrl">
    <section class="content-header">
    <h1>
        @{{ details.school_name }}
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
        <li class="active">@{{ details.school_name }}</li>
    </ol>
    </section>
    <section class="content container-fluid">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Applicants</h1>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <input type="text" placeholder="Search" ng-model="search" class="form-control input-sm">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control input-sm" ng-model="university_link" readonly>
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-default" ng-click="copyUrl(university_link)">
                                        <i class="fa" ng-class="url_copied ? 'fa-check' : 'fa-copy'"></i> 
                                        @{{ url_copied ? 'Copied' : 'Copy' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <table class="table table-bordered">
                    <tr class="bg-blue">
                        <th>Last Name</th>
                        <th>First Name</th>
                        <th>Email</th>
                        <th>Mobile Number</th>
                        <th>Batch</th>
                        <th>Registration Date</th>
                        <th>Source</th>
                        <th class="bg-blue">Applications</th>
                        <th class="bg-blue">Hired</th>
                        <th style="width: 100px;">Resume</th>
                    </tr>
                    <tr ng-repeat="a in applicants | filter:search">
                        <td>@{{ a.lastname }}</td>
                        <td>@{{ a.firstname }}</td>
                        <td>@{{ a.email }}</td>
                        <td>@{{ a.contact_no }}</td>
                        <td>@{{ a.batch }}</td>
                        <td>@{{ a.created_at }}</td>
                        <td>@{{ a.source }}</td>
                        <td>@{{ a.applications }}</td>
                        <td>@{{ a.hired > 0 ? 'Yes' : 'No' }}</td>
                        <td><a target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.id }}" class="btn btn-xs btn-danger">
                            <i class="fa fa-file-pdf-o"></i> View Resume
                        </a></td>
                    </tr>
                    <tr ng-if="(applicants | filter:search).length == 0 ">
                        <td colspan="7">
                            No Records Found.
                        </td>
                    </tr>
                </table>
                <div class="row" ng-if="Math.ceil((applicants|filter:search).length / items) > 1">
                    <div class="col-sm-7">
                        <label><span class="text-blue">@{{ (applicants|filter:search).length }} Results</span> | Page @{{ page  }} out of @{{ Math.ceil((applicants|filter:search).length / items) }}</label>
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
                                ng-disabled="page >= Math.ceil((applicants|filter:search).length / items)"
                                ng-click="paginate(1)"><i class="fa fa-step-forward"></i> Next</button>
                            <button class="btn btn-sm btn-default" 
                                ng-disabled="page >= Math.ceil((applicants|filter:search).length / items)"
                                ng-click="goToLast()"><i class="fa fa-fast-forward"></i> Last</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection