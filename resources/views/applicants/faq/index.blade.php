@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Applicants FAQs
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Applicants FAQs</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="applicantFaqCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Applicants List</h1>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="min-width: 2000px;">
                    <tr class="text-sm bg-blue">
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Emp Status</th>
                        <th>Educational Attainment</th>
                        <th>With Diploma</th>
                        <th>Work On-Site</th>
                        <th>Emp Availability</th>
                        <th>Preferred Shift</th>
                        <th>Business Travel</th>
                        <th>Field Work</th>
                        <th>Willing to Relocate</th>
                        <th>Work From Home</th>
                        <!-- <th>Prev Employee</th>
                        <th>Prev Application</th> -->
                        <th>Experience</th>
                        <th>Remarks</th>
                    </tr>
                    <tr class="bg-gray">
                        <td>
                            <input type="text" class="form-control input-sm" ng-model="search.name" placeholder="Search Name">
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm" ng-model="search.primary_email" placeholder="Search Email">
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm" ng-model="search.primary_mobile" placeholder="Search Mobile">
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm" ng-model="search.city" placeholder="Search City">
                        </td>
                        <td>
                            <select class="form-control input-sm" 
                                ng-model="search.employment_status"
                                ng-options="e as e for e in employment_types"
                            ></select>
                        </td>
                        <td>
                            <select class="form-control input-sm" 
                                ng-model="search.educational_attainment"
                                ng-options="e as e for e in attainments"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.diploma"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.can_work_onsite"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm" 
                                ng-model="search.employment_availability"
                                placeholder="Availability" />
                        </td>
                        <td>
                            <select class="form-control input-sm" 
                                ng-model="search.preferred_shift"
                                ng-options="e as e for e in shifts"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.travel"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.field_work"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.relocate"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.work_from_home"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <!-- <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.prev_employee"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td>
                        <td class="text-center">
                            <select class="form-control input-sm" 
                                ng-model="search.prev_application"
                                ng-options="e.id as e.text for e in toggles"
                            ></select>
                        </td> -->
                        <td class="text-center">
                            <input type="text" class="form-control input-sm" ng-model="search.experience">
                        </td>
                        <td class="text-center">
                            <input type="text" class="form-control input-sm" ng-model="search.cm_remarks">
                        </td>
                    </tr>
                    <tr ng-repeat="a in applicants | filter:search | limitTo:items:offset">
                        <td>@{{ a.name }}</td>
                        <td>@{{ a.primary_email }}</td>
                        <td>@{{ a.primary_mobile }}</td>
                        <td>@{{ a.city }}</td>
                        <td>@{{ a.employment_status }}</td>
                        <td>@{{ a.educational_attainment }}</td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.diploma == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.can_work_onsite == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td>
                            @{{ a.employment_availability }}
                        </td>
                        <td>
                            @{{ a.preferred_shift }}
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.travel == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.field_work == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.relocate == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.work_from_home == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <!-- <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.prev_employee == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td>
                        <td class="text-center">
                            <button disabled class="btn btn-xs" ng-class="a.prev_application == 1 ? 'btn-primary' : 'btn-default'">
                                <i class="fa fa-check"></i>
                            </button>
                        </td> -->
                        <td title="@{{ a.experience.replaceAll(',', '\n') }}">
                            @{{ a.experience.length > 20 ? a.experience.substring(0, 20) + '...' : a.experience  }}
                        </td>
                        <td class="text-center">
                            <button ng-disabled="!a.cm_remarks" class="btn btn-xs btn-default" ng-click="viewRemarks(a.cm_remarks)">Remarks</button>
                        </td>
                    </tr>
                </table>
            </div>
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
</section>
@endsection