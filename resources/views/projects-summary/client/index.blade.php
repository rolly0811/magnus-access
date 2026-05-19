@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    ACTIVATED PROJECT SUMMARY, SOA AND COLLECTION SUMMARY
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Project List</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="projectSummaryController">
	<div class="box box-primary">
    <div class="box-header with-border">
      Project List
    </div>
    <div class="box-body">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-horizontal">
                    <div class="form-group">
                        <label for="" class="control-label col-sm-2">Search </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control input-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" style="width: 2000px; max-width:unset;">
                <thead>
                    <tr>
                        <th class="bg-gray">Project Category</th>
                        <th class="bg-gray">Event ID</th>
                        <th class="bg-gray">Event Title</th>
                        <th class="bg-gray">Start</th>
                        <th class="bg-gray">End</th>
                        <th class="bg-gray">Handler</th>
                        <th class="bg-gray">Generated Code</th>
                        <th class="bg-gray">Project Status</th>
                        <th class="bg-gray">Project Access</th>
                        <th class="bg-red text-center">SOA File</th>
                        <th class="bg-red text-center">Signed SOA</th>
                        <th class="bg-red">Date</th>
                        <!-- <th class="bg-red">SOA Status</th> -->
                        <th class="bg-red">Subtotal</th>
                        <th class="bg-red">Tax</th>
                        <th class="bg-red">Total</th>
                        <th class="bg-red">Due Date</th>
                        <th class="bg-blue">Amount Collected</th>
                        <th class="bg-blue">2307 Amount</th>
                        <th class="bg-blue">2307 File Copy</th>
                        <th class="bg-blue">OR Number </th>
                        <th class="bg-blue">Finance Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-if="projects.length == 0">
                        <td colspan="23">
                            No Records Found.
                        </td>
                    </tr>
                    <tr ng-repeat="p in projects">
                        <td>@{{ p.category }}</td>
                        <td>@{{ p.event_id }}</td>
                        <td>@{{ p.event_title }}</td>
                        <td>@{{ p.start_date }}</td>
                        <td>@{{ p.end_date }}</td>
                        <td>@{{ p.handler_name }}</td>
                        <td>@{{ p.generated_code }}</td>
                        <td>@{{ project_status[p.project_status] }}</td>
                        <td>
                            <a ng-if="p.category_id >= 6" href="/virtual-events/participant-details/@{{ p.id }}" class="btn btn-xs btn-default btn-block">
                                <i class="fa fa-link"></i> View 
                            </a>
                        </td>
                        <td class="text-center">
                            <a target="_blank" href="/projects-summary/@{{ p.id }}/soa/pdf" class="btn btn-xs btn-default" ng-if="p.soa_id">
                                <i class="fa fa-file-pdf-o"></i> @{{ p.soa_number }}
                            </a>
                        </td>
                        <td class="text-center">
                            <div ng-if="p.soa_id">
                                <a target="_blank" href="/uploads/projects/@{{ p.id }}/soa/@{{ p.signed_soa }}" class="btn btn-xs btn-danger" ng-if="p.signed_soa">
                                    <i class="fa fa-file-pdf-o"></i> View File
                                </a>
                                <button class="btn btn-xs btn-default" ng-if="!p.signed_soa" ng-click="showSOAModal(p)">
                                    <i class="fa fa-upload"></i> Upload Signed SOA
                                </button>
                            </div>
                        </td>
                        <td>
                            @{{ p.soa_date ? p.soa_date : '' }}
                        </td>
                        <!-- <td>
                            <span ng-if="p.soa_id">@{{ p.soa_status == 1 ? 'Waiting for Approval' : (p.soa_status == 2 ? 'Approved' : 'For Revision') }}</span>
                        </td> -->
                        <td>
                            @{{ p.soa_id ? p.soa_subtotal.toLocaleString() : '' }}
                        </td>
                        <td>
                            @{{ p.soa_id ? p.soa_tax.toLocaleString() : '' }}
                        </td>
                        <td>
                            @{{ p.soa_id ? p.soa_total.toLocaleString() : '' }}
                        </td>
                        <td>
                            @{{ p.soa_due_date ? p.soa_due_date : '' }}
                        </td>
                        <td>@{{ p.amount_collected }}</td>
                        <td>@{{ p.amount_2307 }}</td>
                        <td>
                            <a ng-if="p.file_2307" href="/uploads/projects/@{{ p.id }}/collections/@{{ p.file_2307 }}" target="_blank" class="btn btn-xs btn-default">
                                <i class="fa fa-file-pdf-o"></i>  View File
                            </a>
                        </td>
                        <td><a ng-if="p.or_file" target="_blank" href="/uploads/projects/@{{ p.id }}/collections/@{{ p.or_file }}">@{{ p.or_number }}</a></td>
                        <td>@{{ p.finance_remarks }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
  </div>

  @include('projects-summary.client.modals')
</section>
@endsection