@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    ACTIVATED PROJECT SUMMARY, SOA AND  COLLECTION SUMMARY
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Project List</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="financeProjectsController">
	<div class="box box-primary">
    <div class="box-header with-border">
      Project List
    </div>
    <div class="box-body">
      <div class="row">
        <div class="col-sm-4">
          <div class="form-horizontal">
            <div class="form-group">
              <label for="" class="control-label col-sm-2">Search</label>
              <div class="col-sm-10">
                <input ng-model="search" placeholder="Enter Search Keyword" type="text" class="form-control input-sm">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered font-sm table-striped" style="min-width: 3000px;">
          <thead>
            <th>Company Name</th>
            <th>Project Category</th>
            <th>Project Status</th>
            <th>Handler</th>
            <th class="bg-gray">Quotation Number</th>
            <th class="bg-gray">Signed Quotation</th>
            <th class="bg-gray">Generated Code</th>
            <th class="bg-gray">FCode</th>
            <th class="bg-red">SOA Number</th>
            <th class="bg-red">Signed SOA</th>
            <th class="bg-red">Date</th>
            <th class="bg-red">SOA Status</th>
            <th class="bg-red">Subtotal</th>
            <th class="bg-red">Tax</th>
            <th class="bg-red">Total Amount</th>
            <th class="bg-red">Due Date</th>
            <th class="bg-blue">Collection Details</th>
            <th class="bg-blue">Mode of Payment</th>
            <th class="bg-blue">Bank</th>
            <th class="bg-blue">Check Number</th>
            <th class="bg-blue">Amount Collected</th>
            <th class="bg-blue">2307 Amount</th>
            <th class="bg-blue text-center">2307 File Copy</th>
            <th class="bg-blue">OR Number</th>
            <th class="bg-blue">Finance Remarks Status</th>
          </thead>
          <tbody>
            <tr ng-repeat="p in projects | filter:search | limitTo:items:offset">
              <td>@{{ p.company_name }}</td>
              <td>@{{ p.category }}</td>
              <td>@{{ project_status[p.project_status] }}</td>
              <td>@{{ p.handler_name }}</td>
              <td>@{{ p.quotation_number }}</td>
              <td>
                <a target="_blank" href="/uploads/projects/@{{ p.id }}/quotation/@{{ p.signed_quotation }}" class="btn btn-xs btn-primary btn-block" ng-if="p.signed_quotation">
                  <i class="fa fa-file-pdf-o"></i> View
                </a>
              </td>
              <td>
                @{{ p.generated_code }}
              </td>
              <td>
                @{{ p.fcode }}
              </td>
              <td>
                <div ng-if="p.signed_quotation">

                  <a href="/projects/soa/create/@{{ p.id }}" class="btn btn-default btn-xs" ng-if="!p.soa_number">
                    <i class="fa fa-plus"></i> Create SOA
                  </a>
                  <a ng-if="p.soa_status == 1 || p.soa_status == 2" target="_blank" href="/projects/soa/pdf/@{{ p.id }}" >@{{ p.soa_number }}</a>
                  <a ng-if="p.soa_status == 3" target="_self" href="/projects/soa/create/@{{ p.id }}" >@{{ p.soa_number }}</a>

                </div>
              </td>
              <td>
                <a href="/uploads/projects/@{{ p.id }}/soa/@{{ p.signed_soa }}" class="btn btn-xs btn-danger btn-block" ng-if="p.signed_soa"><i class="fa fa-file-pdf-o"></i> View File</a>

                <button class="btn btn-xs btn-default btn-block" ng-click="uploadSignedSoa(p)" 
                  ng-if="!p.signed_soa && p.soa_id">
                  <i class="fa fa-upload"></i> Upload
                </button>
              </td>
              <td>@{{ p.soa_date }}</td>
              <td><span ng-if="p.soa_id">@{{ p.soa_status == 1 ? 'Waiting for Approval' : (p.soa_status == 2 ? 'Approved' : 'To be Revised') }}</span></td>
              <td>@{{ p.soa_subtotal }}</td>
              <td>@{{ p.soa_tax }}</td>
              <td>@{{ p.soa_total }}</td>
              <td>@{{ p.soa_due_date }}</td>
              <td class="text-center">
                <button class="btn btn-xs btn-default" ng-click="viewCollectionDetails(p)" ng-if="p.signed_soa">
                  <i class="fa fa-book"></i> View Details
                </button>
              </td>
              <td>@{{ p.payment_mode }}</td>
              <td>@{{ p.bank }}</td>
              <td>@{{ p.check_number ? p.check_number : '' }}</td>
              <td>@{{ p.amount_collected }}</td>
              <td>@{{ p.amount_2307 }}</td>
              <td class="text-center">
                <a class="btn btn-primary btn-xs" 
                  target="_blank" href="/uploads/projects/@{{ p.id }}/collections/@{{ p.file_2307 }}"
                  ng-if="p.file_2307">
                    <i class="fa fa-file-pdf-o"></i> View File
                  </a>
              </td>
              <td>
                <a ng-if="p.or_file" target="_blank" href="/uploads/projects/@{{ p.id }}/collections/@{{ p.or_file }}">@{{ p.or_number }}</a>
                <span ng-if="!p.or_file">@{{ p.or_number }}</span>
              </td>
              <td>@{{ p.finance_remarks }}</td>
            </tr>
            <tr ng-if="projects == undefined || projects.length == 0">
              <td colspan="26">No Records Found</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="row">
        <div class="col-sm-6">
        <label><span class="text-blue">@{{ (projects|filter:search).length }} Results</span> | Page @{{ page  }} out of @{{ Math.ceil((projects|filter:search).length / items) }}</label>
        </div>
        <div class="col-sm-6">
          <div class="btn-group pull-right" ng-if="Math.ceil((projects | filter:search).length / items) > 1">
            <button class="btn btn-sm btn-default" 
              ng-disabled="page <= 1"
              ng-click="goToPage(1)">
              <i class="fa fa-fast-backward"></i> First
            </button>
            <button class="btn btn-sm btn-default" 
              ng-disabled="page <= 1"
              ng-click="paginate(-1)">
              <i class="fa fa-backward"></i> Prev
            </button>
            <button class="btn btn-sm btn-default"
              ng-disabled="page >= Math.ceil((projects | filter:search).length / items)"
              ng-click="paginate(1)">
              Next <i class="fa fa-forward"></i>
            </button>
            <button class="btn btn-sm btn-default"
              ng-disabled="page >= Math.ceil((projects | filter:search).length / items)"
              ng-click="goToPage(Math.ceil((projects | filter:search).length / items))">
              Last <i class="fa fa-fast-forward"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('projects.finance.modals')
</section>
@endsection