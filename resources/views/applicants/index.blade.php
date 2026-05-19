@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Applicants
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Applicants</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="applicantCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="box-title">List</h1>
                </div>
                <div class="col-md-6">
                    <div class="form-group text-right">
                        <button class="btn btn-sm btn-primary" ng-click="addApplicant()">
                            <i class="fa fa-plus"></i> Register New Applicant
                        </button>

                        <button class="btn btn-sm btn-success" ng-click="uploadApplicant()">
                            <i class="fa fa-file-excel-o"></i> Upload Applicants
                        </button>
                        
                        @if(Auth::user()->account_type == 'admin')
                        <button ng-click="exportRecords()" class="btn btn-sm btn-warning">
                            <i class="fa fa-download"></i> Export Records
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <input type="text" ng-change="resetPage()" placeholder="Search" ng-model="search" class="form-control input-sm">
                    </div>
                </div>
                
                <div class="col-sm-6">
                    <div class="btn-group pull-right">
                        <button class="btn btn-sm" 
                            ng-class="status == 'Online' ? 'btn-primary' : 'btn-default'" 
                            ng-click="reloadApplications('Online')">
                                <i class="fa fa-spinner fa-spin" 
                                    ng-if="status == 'Online' && applicants_loading"></i> Online Now
                            </button>
                        <button class="btn btn-sm" 
                            ng-class="status == 'Active' ? 'btn-primary' : 'btn-default'" 
                            ng-click="reloadApplications('Active')">
                                <i class="fa fa-spinner fa-spin" 
                                    ng-if="status == 'Active' && applicants_loading"></i> Active
                            </button>
                        <button class="btn btn-sm" 
                            ng-class="status == 'Not-Active' ? 'btn-primary' : 'btn-default'" 
                            ng-click="reloadApplications('Not-Active')">
                                <i class="fa fa-spinner fa-spin"
                                    ng-if="status == 'Not-Active' && applicants_loading"></i> Not-Active
                            </button>
                        <button class="btn btn-sm" 
                            ng-class="status == '' ? 'btn-primary' : 'btn-default'" 
                            ng-click="reloadApplications('')">
                                <i class="fa fa-spinner fa-spin"
                                    ng-if="status == '' && applicants_loading"></></i> All
                            </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width: 1800px;">
                    <tr class="bg-blue">
                        <th>
                            Email
                        </th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Call Center Exp</th>
                        <th>Registration Date</th>
                        <th style="width: 190px;">Resume/NSRP/FAQ</th>
                        @if(Auth::user()->account_type == 'career-manager')
                        <th>FAQ</th>
                        @endif
                        <th>Remarks</th>
                        <!-- <th>IP Address</th> -->
                        <th>Career Manager</th>
                        <th>Source</th>
                        <th>Applying For</th>
                        <th>Delete</th>
                    </tr>
                    <tr ng-repeat="(idx, a) in applicants|filter:search|limitTo:items:offset">
                        <td>
                            <button class="btn btn-xs btn-default" 
                                ng-if="status == 'Not-Active'" 
                                ng-click="sendActivation(a.user_id, a.email)">
                                <i class="fa fa-refresh"></i>
                            </button>

                            <i class="fa fa-circle text-green" ng-if="status == 'Online'"></i>
                            <i class="fa fa-check-circle text-blue" ng-if="status == 'Active'"></i>
                            &nbsp;
                            @{{ a.email }}
                        </td>
                        <td>
                            @{{ a.firstname}}
                        </td>
                        <td>
                            @{{ a.lastname}}
                        </td>
                        <td>
                            @{{ a.contact_no}}
                        </td>
                        <td>
                            @{{ a.municipality}}
                        </td>
                        <td>
                            @{{ a.call_center_exp }}
                        </td>
                        <td>
                            @{{ convertToDate(a.created_at) | date : 'dd-MMM-yyyy hh:mm a' }}
                        </td>
                        <td>
                            <div>
                                <a class="btn btn-xs btn-danger" target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.id }}">
                                    <i class="fa fa-file-pdf-o"></i> Resume
                                </a>
                                <a class="btn btn-xs btn-default" target="_blank" href="https://magnusjobfair.com/pdf/applicant-nsrp/@{{ a.id }}">
                                    <i class="fa fa-file-pdf-o"></i> NSRP
                                </a>
                                <a ng-if="a.career_manager_id" class="btn btn-xs btn-warning" target="_blank" href="/applicants/pdf/faq/@{{ a.id }}">
                                    <i class="fa fa-file-pdf-o"></i> FAQ
                                </a>
                            </div>
                            <small class="text-center">
                                <a class="text-red" target="_blank" href="https://magnusjobfair.com/uploads/applicants/resume/@{{ a.user_id }}/@{{ a.resume }}" ng-if="a.resume">
                                    Uploaded Resume
                                </a>
                            </small>
                        </td>
                        @if(Auth::user()->account_type == 'career-manager')
                        <td>
                            <a href="/cm/applicants/@{{ a.id }}/faq"  target="_blank" class="btn btn-xs btn-default">
                                <i class="fa fa-newspaper-o"></i> View
                            </a>
                        </td>
                        @endif
                        <td>
                            <span ng-if="a.handler_remarks">
                                <a class="pointer" title="@{{ a.handler_remarks }}" ng-click="viewRemarks(a, a.idx)">@{{ a.handler_remarks.length >= 20 ? a.handler_remarks.substring(0, 20) + '...' : a.handler_remarks }}</a>
                            </span>
                            <span ng-if="!a.handler_remarks">
                                <a class="pointer text-gray" ng-click="viewRemarks(a)">+Add Remarks</a>
                            </span>
                        </td>
                        <!-- <td>@{{ a.ip_address }}</td> -->
                        <td>@{{ a.career_manager }}</td>
                        <td>@{{ a.source }}</td>
                        <td>@{{ a.applying_for }}</td>
                        <td>
                            <button class="btn btn-xs btn-danger" ng-click="delete(a, a.idx)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr ng-if="applicants.length == 0">
                        <td colspan="5">No Records Found.</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box-footer">
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>
                            <span class="text-blue">@{{ (applicants|filter:search).length }} Results</span> |
                            <span>Page @{{ page }} of @{{ Math.ceil((applicants|filter:search).length / items) == 0 ? 1 : Math.ceil((applicants|filter:search).length / items) }}</span>
                        </label>
                    </div>
                </div>
                <div class="col-sm-6 text-right">
                    <div class="form-group">
                        <div class="btn-group" ng-if="applicants.length > items">
                            <button class="btn btn-sm btn-default" 
                                ng-disabled="page == 1"
                                ng-click="goToPage(1)">
                                <i class="fa fa-fast-backward"></i> First
                            </button>
                            <button class="btn btn-sm btn-default" 
                                ng-disabled="page == 1"
                                ng-click="paginate(-1)">
                                <i class="fa fa-backward"></i> Prev
                            </button>
                            <button class="btn btn-sm btn-default" 
                                ng-disabled="page >= Math.ceil((applicants|filter:search).length / items)"
                                ng-click="paginate(1)">
                                Next <i class="fa fa-forward"></i>
                            </button>
                            <button class="btn btn-sm btn-default" 
                                ng-disabled="page >= Math.ceil((applicants|filter:search).length / items)"    
                                ng-click="goToPage(Math.ceil((applicants|filter:search).length / items))">
                                Last <i class="fa fa-fast-forward"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalRemarks" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">@{{ applicant.firstname }} @{{ applicant.lastname }}</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Remarks</label>
                        <textarea rows="5" type="text" class="form-control input-sm" ng-model="applicant.handler_remarks"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" 
                        ng-disabled="!applicant.handler_remarks"
                        ng-click="saveRemarks()"><i class="fa fa-check"></i> Save</button>
                </div>
            </div>
        </div>
    </div>

    <div id="applicantModalUpload" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Upload Excel File</h4>
                </div>
                <div class="modal-body">
                    <form id="uploadForm" action="/applicants/upload" method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <input type="file" class="form-control input-sm" name="file" required>
                            <div class="text-right">
                                <small>
                                    @if(Auth::user()->account_type != 'career-manager')
                                    <a href="/template/samples/applicants.xlsx">Sample Applicant Template</a>
                                    @else
                                    <a href="/template/samples/faq-template.xlsx">Sample FAQ Template</a>
                                    @endif
                                </small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-click="uploadApplicantList()">
                        <i class="fa fa-check"></i> Upload
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="applicantModal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Applicant Details</h4>
                </div>
                <div class="modal-body">
                    <form name="applicantForm">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">First Name*</label>
                                    <input type="text" class="form-control input-sm" 
                                        name="firstname"
                                        required
                                        placeholder="Enter First Name" 
                                        ng-model="applicant.firstname"/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Last Name*</label>
                                    <input type="text" class="form-control input-sm" 
                                        name="lastname"
                                        required
                                        placeholder="Enter Last Name" 
                                        ng-model="applicant.lastname"/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Birthdate</label>
                                    <input type="date" class="form-control input-sm" ng-model="applicant.birthdate" name="birthdate" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Email*</label>
                                    <input type="email" class="form-control input-sm"
                                        name="email" 
                                        required
                                        placeholder="Enter Email Address" 
                                        ng-model="applicant.email"/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Mobile*</label>
                                    <input type="text" class="form-control input-sm" 
                                        name="contact_no"
                                        required
                                        placeholder="Enter Mobile Number" 
                                        ng-model="applicant.contact_no"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Educational Attainment</label>
                            <select class="form-control input-sm" 
                                name="highest_educational_level"
                                ng-model="applicant.highest_educational_level"
                                ng-options="ed for ed in attainments">
                            </select>
                        </div>
                        <div>
                            <label for="">Address</label>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control input-sm" placeholder="House No/Street" name="house_no"
                                            ng-model="applicant.house_no"/>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control input-sm" placeholder="Barangay" name="barangay"
                                            ng-model="applicant.barangay"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <select class="form-control input-sm" 
                                            name="municipality"
                                            ng-model="applicant.municipality"
                                            ng-options="c.city_name as c.city_name for c in cities">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <select class="form-control input-sm" 
                                            name="province"
                                            ng-model="applicant.province"
                                            ng-options="p.province_name as p.province_name for p in provinces">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Source</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.source" />
                            </div>
                            <div class="form-group">
                                <label for="">Remarks</label>
                                <textarea rows="5" class="form-control input-sm" ng-model="applicant.handler_remarks"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-disabled="!applicantForm.$valid" ng-click="saveApplicant()">
                        <i class="fa fa-save"></i> Save Applicant
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->account_type)
    <!-- Modal -->
    <div id="modalExport" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Export Applicant Records</h4>
                </div>
                <div class="modal-body">
                    <form action="/api/applicants/csv" method="get">
                        <div class="form-group">
                            <label for="">Start Date</label>
                            <input type="date" class="form-control" name="start" ng-model="export.start">
                        </div>
                        <div class="form-group">
                            <label for="">End Date</label>
                            <input type="date" class="form-control" name="end" ng-model="export.end">
                        </div>
                        <div class="form-group">
                            <label for="">Status</label>
                            <select name="status" id="" class="form-control input-sm">
                                <option value="">All</option>
                                <option value="Active">Active</option>
                                <option value="Not-Active">Not-Active</option>
                            </select>
                        </div>
                        {{ csrf_field() }}
                        <button class="btn btn-sm btn-primary btn-block" type="submit">
                            <i class="fa fa-check"></i> Export
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="modalActivation" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Activation Link</h4>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success">
                        <a href="" data-dismiss="alert" class="close">&times;</a>
                          Activation Link has been sent to @{{ activation.email }}! <i class="fa fa-check"></i>
                    </div>
                    <div class="form-group">
                        <label for="">Activation Link</label>
                        <textarea readonly class="form-control input-sm" ng-model="activation.link" rows="5"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</section>
@endsection