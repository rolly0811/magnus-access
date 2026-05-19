@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    PROJECT REQUESTS
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Project List</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="clientProjectController">
	<div class="box box-primary">
    <div class="box-header with-border">
      Project List
    </div>
    <div class="box-body">
        <div class="form-group">
            <div class="dropdown pull-right">
                <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">Create New Request
                <span class="caret"></span></button>
                <ul class="dropdown-menu">
                    <li><a class="pointer" ng-click="createNewEvent(6)">Job Fair/SRA</a></li>
                    <li><a class="pointer" ng-click="createNewEvent(7)">Hiring Employers</a></a></li>
                    <li><a class="pointer" ng-click="createNewEvent(8)">Featured</a></a></li>
                    <li><a class="pointer" ng-click="createNewEvent(3)">Special Events</a></li>
                    <li><a class="pointer" ng-click="createNewEvent(4)">Others</a></li>

                </ul>
            </div>
            <div style="clear:both;"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" style="min-width: 1500px;">
                <thead>
                    <tr class="bg-blue">
                        <th>Date</th>
                        <th>Requested By</th>
                        <th>Project Category</th>
                        <th class="text-center">Request Details</th>
                        <th>Handler</th>
                        <th>Request Status</th>
                        <th class="text-center">Quotation</th>
                        <th class="text-center">Signed Quotation</th>
                        <th>Generated Code</th>
                        <th>Quotation Date</th>
                        <th>Project Status</th>
                        <th>Subtotal</th>
                        <th>Total Applications</th>
                        <th class="text-center">Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="p in projects|limitTo:page_items:page_offset">
                        <td>@{{ p.created_at }}</td>
                        <td>@{{ p.requested_by }}</td>
                        <td>@{{ p.category }}</td>
                        <td class="text-center">
                            <button class="btn btn-default btn-xs" ng-click="viewRequestDetails(p)">
                                <i class="fa fa-info-circle"></i> View Details
                            </button>
                        </td>
                        <td>@{{ p.handler }}</td>
                        <td>@{{ request_status[p.request_status] }}</td>
                        <td class="text-center">
                            <a ng-if="p.quotation_status == 2" target="_blank" 
                                href="/companies/projects/quotation/@{{ p.quotation_number }}/pdf" 
                                class="btn btn-xs btn-default btn-block ">
                                <i class="fa fa-file-pdf-o"></i> @{{ p.quotation_number }}
                            </a>
                        </td>
                        <td class="text-center">
                            <div ng-if="p.quotation_status == 2" >
                                <button class="btn btn-xs btn-primary" ng-if="p.signed_quotation" ng-click="viewQuotationFile(p)">
                                    <i class="fa fa-file-pdf-o"></i> View File
                                </button>
                                <button class="btn btn-xs btn-default" ng-if="!p.signed_quotation" ng-click="openQuotationModal(p)">
                                    <i class="fa fa-upload"></i> Upload
                                </button>
                            </div>
                        </td>
                        <td>
                            @{{ p.generated_code }}
                        </td>
                        <td>
                            @{{ p.quotation_date }}
                        </td>
                        <td>
                            @{{ project_status[p.project_status] }}
                        </td>
                        <td>
                            @{{ p.subtotal }}
                        </td>
                        <td>
                            @{{ p.total_applications }}
                        </td>
                        <td class="text-center">
                            <div ng-if="p.request_status == 4">
                                <!-- <button class="btn btn-xs btn-warning" ng-click="editRequest(p)">
                                    <i class="fa fa-edit"></i>
                                </button> -->
                                <button class="btn btn-xs btn-danger" ng-click="deleteRequest(p)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr ng-if="projects == undefined || projects.length == 0">
                        <td colspan="14">
                            No Record's Found.
                        </td>
                    </tr>
                </tbody>
                <tfoot ng-if="projects.length > page_items">
                    <tr>
                        <td colspan="11">
                            <div class="btn-group pull-right">
                                <button class="btn btn-sm btn-default" ng-click="goToFirst()" ng-disabled="page == 1">
                                    <i class="fa fa-fast-backward"></i> First
                                </button>
                                <button class="btn btn-sm btn-default" ng-click="paginate(-1)" ng-disabled="page == 1">
                                    <i class="fa fa-backward"></i> Prev
                                </button>
                                <button class="btn btn-sm btn-default" ng-click="paginate(1)" ng-disabled="page >= Math.ceil(projects.length / page_items)">
                                    Next <i class="fa fa-forward"></i>
                                </button>
                                <button class="btn btn-sm btn-default" ng-click="goToLast()" ng-disabled="page >= Math.ceil(projects.length / page_items)">
                                    Last <i class="fa fa-fast-forward"></i>
                                </button>
                            </div>
                            <div style="clear:both;"></div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
  </div>

  @include('projects.client.modals')
</section>
@endsection