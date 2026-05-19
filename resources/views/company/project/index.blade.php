@extends('layouts.admin')
@section('content')
<div ng-controller="companyProjectController">
  <section class="content-header">
    <h1>
      @{{ company.company_name }}
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li><a href="/companies/details?id=@{{company.id}}"> @{{ company.company_name }}</a></li>
      <li class="active">Projects</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content container-fluid">
    <div class="box box-primary">
      <div class="box-header with-border">
        <h1 class="box-title">Projects</h1>
      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-xs-6">
            <div class="form-group mt-15">
              <div class="input-group">
                <input type="text" class="form-control input-sm" placeholder="Search">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default">
                    <i class="fa fa-search"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped" style="width:2000px;">
            <thead>
              <tr>
                <th>Date</th>
                <th>Requested By</th>
                <th>Category</th>
                <th>Request Details</th>
                <th>Handler</th>
                <th>Request Status</th>
                <th>Project Status</th>
                <th>FCode</th>
                <th class="bg-gray">Generated Code</th>
                <th class="bg-gray">Quotation</th>
                <th class="bg-gray">Quotation Date</th>
                <th class="bg-gray">Approval Status</th>
                <th class="bg-gray">Signed Quotation</th>
                <th class="bg-blue">SOA No</th>
                <th class="bg-blue">Signed SOA</th>
                <th class="bg-blue">Subtotal</th>
                <th class="bg-blue">Tax</th>
                <th class="bg-blue">Total</th>
                <th class="bg-blue">Due Date</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="p in projects">
                <td>
                  @{{ p.created_at }}
                </td>
                <td>@{{ p.requested_by }}</td>
                <td>@{{ p.category }}</td>
                <td>@{{ p.request_details }}</td>
                <td>@{{ p.handler_name }}</td>
                <td>@{{ status.request[p.request_status] }}</td>
                <td>
                  @{{ status.project[p.project_status] }}
                </td>
                <td>
                  @{{ p.fcode }}
                </td>
                <td>
                  <a href="#">@{{ p.generated_code }}</a>
                </td>
                <td>
                  <span ng-if="p.quotation_number">
                    <a href="#" ng-click="viewQuotationDetails(p)">@{{ p.quotation_number }}</a> 
                    <button class="btn btn-default btn-xs"><i class="fa fa-download"></i></button>
                  </span>
                  <span ng-if="!p.quotation_number">
                    <a href="/companies/projects/quotation?id=@{{ p.id }}" target="_self" class="btn btn-default btn-xs"><i class="fa fa-plus"></i> Add Quotation</a>
                  </span>
                </td>
                <td>@{{ p.quotation_date }}</td>
                <td>@{{ status.approval[p.approval_status] }}</td>
                <td class="text-center">
                  <button class="btn btn-danger btn-xs"><i class="fa fa-download"></i> View File</button>
                </td>
                <td>
                  @{{ p.soa_number }}
                </td>
                <td class="text-center">
                  <button class="btn btn-xs btn-danger" ng-if="p.soa_number"><i class="fa fa-download"></i> View File</button>
                </td>
                <td>
                  @{{ p.soa_subtotal }}
                </td>
                <td>
                  @{{ p.soa_tax }}
                </td>
                <td>
                  @{{ p.soa_total }}
                </td>
                <td>
                  @{{ p.due_date }}
                </td>
                <td>@{{ p.remarks }}</td>
              </tr>
              <tr ng-if="projects.length == 0 || projects == undefined">
                <td colspan="22">No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection