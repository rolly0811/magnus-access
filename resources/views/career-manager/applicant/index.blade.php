@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="applicantCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-sm-8">
                    <h1 class="box-title">Applicants</h1>
                </div>
                <div class="col-sm-4 text-right">
                    <button class="btn btn-sm btn-success" ng-click="uploadApplicant()">
                        <i class="fa fa-file-excel-o"></i> Bulk Applicant Registration
                    </button>
                    <button class="btn btn-sm btn-primary" ng-click="addApplicant()">
                        <i class="fa fa-plus"></i> Register New Applicant
                    </button>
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
                <div class="col-sm-6 text-right">
                    <div class="btn-group">
                        <button class="btn btn-sm" 
                            ng-class="status == 'Active' ? 'btn-primary' : 'btn-default'"
                            ng-click="reloadApplications('Active')">Active</button>
                        <button class="btn btn-sm" 
                            ng-class="status == 'Not-Active' ? 'btn-primary' : 'btn-default'"
                            ng-click="reloadApplications('Not-Active')">Not-Active</button>
                        <button class="btn btn-sm" 
                            ng-class="status == '' ? 'btn-primary' : 'btn-default'"
                            ng-click="reloadApplications('')">All</button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <tr class="bg-blue">
                    <th>Email</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Mobile</th>
                    <th>City</th>
                    <th>Registration Date</th>
                    <th>Source</th>
                    <th style="width: 140px;">Resume/NSRP</th>
                    <th>FAQ</th>
                </tr>
                <tr ng-repeat="(idx, a) in applicants|filter:search|limitTo:items:offset">
                    <td>
                        <button class="btn btn-xs btn-default" 
                            ng-if="a.status == 'Not-Active'"
                            ng-click="sendActivation(a.user_id)">
                            <i class="fa fa-refresh"></i>
                        </button>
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
                        @{{ convertToDate(a.created_at) | date : 'dd-MMM-yyyy hh:mm a' }}
                    </td>
                    <td>@{{ a.source }}</td>
                    <td>
                        <a class="btn btn-xs btn-danger" target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.id }}">
                            <i class="fa fa-file-pdf-o"></i> Resume
                        </a>
                        <a class="btn btn-xs btn-warning" target="_blank" href="https://magnusjobfair.com/pdf/applicant-nsrp/@{{ a.id }}">
                            <i class="fa fa-file-pdf-o"></i> NSRP
                        </a>
                    </td>
                    <td>
                        <a href="/cm/applicants/@{{ a.id }}/faq" class="btn btn-xs btn-default">
                            <i class="fa fa-newspaper-o"></i> View
                        </a>
                    </td>
                </tr>
                <tr ng-if="applicants.length == 0 && !applicants_loading">
                    <td colspan="5">No Records Found.</td>
                </tr>
                <tr ng-if="applicants_loading">
                    <td colspan="5">Loading Records...</td>
                </tr>
            </table>
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>
                            <span class="text-blue">@{{ (applicants|filter:search).length }} Results</span> |
                            <span>Page @{{ page }} of @{{ Math.ceil((applicants|filter:search).length / items) }}</span>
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

    <!-- Modal -->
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
                                <textarea rows="5" class="form-control input-sm" ng-model="remarks"></textarea>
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
                                    <a href="/template/samples/faq-template.xlsx">Sample FAQ Template</a>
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
</section>
@endsection