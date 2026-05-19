 @extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Universities
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Schools</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="schoolCtrl">
	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">List</h1>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <input type="text" class="form-control input-sm" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="form-group text-right">
                        <button class="btn btn-sm btn-primary" ng-click="addSchool()">
                            <i class="fa fa-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width: 1200px;">
                    <tr class="bg-blue">
                        <th>School/University</th>
                        <!-- <th>Address</th> -->
                        <th>Applicants</th>
                        <th>Active Users</th>
                        <th>Registration Link</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                    <tr ng-repeat="(idx, s) in schools">
                        <td>@{{ s.school_name }} (@{{ s.school_code }})</td>
                        <!-- <td>@{{ s.school_address }}</td> -->
                        <td>
                            <a class="pointer" ng-click="viewApplicants(s)">
                                @{{ s.applicants ? s.applicants : 0 }} Applicant(s)
                            </a>
                        </td>
                        <td>
                            <a href="/schools/@{{ s.id }}/users">@{{ s.users }} User(s)</a>
                        </td>
                        <td>
                            <a href="https://magnusjobfair.com/register?ref=@{{ s.reference_code }}">
                            https://magnusjobfair.com/register?ref=@{{ s.reference_code }}
                            </a>
                        </td>
                        <td>
                            <button class="btn btn-xs btn-primary" ng-click="editSchool(s)">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-xs btn-danger" ng-click="deleteSchool(idx, s.id)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="modalSchool" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">School Details</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">University Code</label>
                        <input type="text" ng-model="school.school_code" class="form-control input-sm">
                    </div>
                    <div class="form-group">
                        <label for="">University Name</label>
                        <input type="text" ng-model="school.school_name" class="form-control input-sm">
                    </div>
                    <div class="form-group">
                        <label for="">Address</label>
                        <input type="text" ng-model="school.school_address" class="form-control input-sm">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-click="saveSchool()">
                        <i class="fa fa-check"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="modalApplicants" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Applicants</h4>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr class="bg-blue">
                                <th>Last Name</th>
                                <th>First Name</th>
                                <th>Contact Number</th>
                                <th>Email</th>
                                <th>Batch</th>
                                <th>Files</th>
                            </tr>
                            <tr ng-repeat="a in applicants">
                                <td>@{{ a.lastname }}</td>
                                <td>@{{ a.firstname }}</td>
                                <td>@{{ a.contact_no }}</td>
                                <td>@{{ a.email }}</td>
                                <td>@{{ a.batch }}</td>
                                <td>
                                    <a target="_blank" href="http://magnusjobfair.com/pdf/applicant-resume/@{{ a.id }}"  
                                        class="btn btn btn-xs btn-danger">
                                        <i class="fa fa-file-pdf-o"></i> Resume
                                    </a>
                                    <a target="_blank" href="http://magnusjobfair.com/pdf/applicant-nsrp/@{{ a.id }}" 
                                        class="btn btn btn-xs btn-default">
                                        <i class="fa fa-file-pdf-o"></i> NSRP
                                    </a>
                                    <a ng-if="a.faq_id" target="_blank" href="http://magnusjobfair.com/applicants/pdf/faq/@{{ a.id }}" 
                                        class="btn btn btn-xs btn-warning">
                                        <i class="fa fa-file-pdf-o"></i> FAQ
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection