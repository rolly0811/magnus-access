@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Company Details
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Company Details</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="companyDetailsController">
	<div class="box box-primary">
		<div class="box-body">
      <div class="row">
        <div class="col-sm-6">
          <table class="table table-bordered">
            <tr>
              <td colspan="2">
                <table>
                  <tr>
                    <td>
                      <img ng-if="company.details.logo" alt="loading" src="/uploads/companies/@{{ company.details.id }}/@{{ company.details.logo }}?@{{ company.details.updated_at }}" width="120" class="mr-15">
                      <img ng-if="!company.details.logo" alt="loading" src="/images/no-image.png" width="120" class="mr-15">
                    </td>
                    <td>
                      <div>
                        <label class="text-blue text-uppercase text-lg">
                          <a target="_self" href="/companies/edit/@{{ company.details.id }}" class="text-blue"><i class="fa fa-edit"></i> @{{ company.details.company_name }}</a>
                        </label>
                      </div>
                      <div class="form-group-sm">@{{ company.details.office_address }}, @{{ company.details.office_municipality }}, @{{ company.details.office_province }}, @{{ company.details.office_country }}</div>
                      <a ng-if="company.details.social_media_page" target="_blank" href="@{{ company.details.social_media_page }}" class="btn btn-xs btn-primary">
                        <i class="fa fa-facebook"></i> Facebook
                      </a>
                      <a ng-if="company.details.website" target="_blank" href="@{{ company.details.website }}" class="btn btn-xs btn-success">
                        <i class="fa fa-globe"></i> Website
                      </a>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td colspan="2">
                <div class="form-group"><label>Company Profile</label></div>
                <div style="max-height:200px; overflow-y: auto;">
                  <div ng-bind-html="company.details.company_profile"></div>
                </div>
              </td>
            </tr>
            <tr ng-if="company.details.special_instruction">
              <td colspan="2">
                <div class="form-group"><label>Special Instruction Remarks</label></div>
                <div style="max-height:200px; overflow-y: auto;">
                  <div ng-bind-html="company.details.special_instruction"></div>
                </div>
              </td>
            </tr>
          </table>
        </div>
        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-6">
              <h4 class="v-margin-5">
                <label class="text-blue">BILLING INFORMATION</label>
              </h4>
            </div>
            <div class="col-xs-6 text-right">
              <button class="btn btn-warning btn-sm" type="button" ng-click="viewBilling(company.details.id)"><i class="fa fa-edit"></i> Edit</button>
            </div>
          </div>
          <table class="table table-bordered">
            <tbody>
              <tr>
                <td><label>COMPANY TIN:</label></td>
                <td>@{{ company.details.tin }}</td>
              </tr>
              <tr>
                <td><label>TAX TYPE:</label></td>
                <td>@{{ taxTypes[company.details.tax_type-1].text }}</td>
              </tr>
              <tr ng-if="company.details.tax_type == 2 && company.details.non_vat_type == 1">
                <td>
                  <strong>PEZA CERTIFICATE #</strong>
                </td>
                <td>
                  <div>
                    <small class="text-blue">@{{ company.details.certificate_number }}</small>
                  </div>
                  Valid from @{{ convertDate(company.details.certificate_issue_date) | date : 'MMM dd yyyy' }} to @{{ convertDate(company.details.certificate_exp_date) | date : 'MMM dd yyyy' }}
                </td>
              </tr>
              <tr ng-if="company.details.tax_type == 2 && company.details.non_vat_type == 2">
                <td>
                  <strong>TAX EXCEMPT CERTIFICATE NUMBER #</strong>
                </td>
                <td>
                  <div>
                    <small class="text-blue">@{{ company.details.certificate_number }}</small>
                  </div>
                  Valid from @{{ convertDate(company.details.certificate_issue_date) | date : 'MMM dd yyyy' }} to @{{ convertDate(company.details.certificate_exp_date) | date : 'MMM dd yyyy' }}
                </td>
              </tr>
              <tr>
                <td><label>WILL DEDUCT(%):</label></td>
                <td>@{{ company.details.will_deduct ? company.details.will_deduct + '%' : '0%' }}</td>
              </tr>
              <tr>
                <td><label>COMPANY REQUIRED PURCHASE ORDER:</label></td>
                <td>@{{ company.details.required_po ? 'YES' : 'NO' }}</td>
              </tr>
              <tr>
                <td><label>MODE OF PAYMENT:</label></td>
                <td>@{{ paymentModes[company.details.payment_mode - 1].text }}</td>
              </tr>
              <tr>
                <td><label>PREFERED BILLING DELIVERY:</label></td>
                <td>@{{ billingDeliveries[company.details.billing_delivery - 1].text }}</td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>

      <div class="row">
        <hr/>
      </div>
      <div class="row">
        <div class="col-xs-6">
          <h4 class="v-margin-5">
            <label class="text-blue">DIRECTORY SUMMARY</label>
          </h4>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered" style="min-width: 1800px !important;">
          <thead>
            <tr class="bg-gray">
              <th>Contact Person</th>
              <th>Position</th>
              <th>Department</th>
              <th>Branch Address</th>
              <th>Primary Email</th>
              <th>Secondary Email</th>
              <th>Mobile</th>
              <th>Company Mobile</th>
              <th>Landline</th>
              <th>Ext</th>
              <th>Call Time</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
            <tbody>
            <tr>
              <td colspan="12" ng-if="company.directories.length == 0 || company.directories == undefined">No Records Found.</td>
            </tr>
            <tr ng-repeat="(idx, d) in company.directories">
                <td>
                  @{{ d.contact_person }}
                </td>
                <td>
                  @{{ d.position }}
                </td>
                <td>
                  @{{ d.department }}
                </td>
                <td>
                  @{{ d.branch_address }}
                </td>
                <td>
                  @{{ d.primary_email }}
                </td>
                <td>
                  @{{ d.secondary_email }}
                </td>
                <td>
                  @{{ d.personal_mobile }}
                </td>
                <td>
                  @{{ d.company_mobile }}
                </td>
                <td>
                  @{{ d.landline }}
                </td>
                <td>
                  @{{ d.ext }}
                </td>
                <td>
                  @{{ d.call_time }}
                </td>
                <td>
                  @{{ d.status }}
                </td>
                <td>
                  @{{ d.remarks }}
                </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="row">
        <hr />
      </div>
      <section>
        <div class="row">
          <div class="col-xs-6">
            <h4 class="v-margin-5">
              <label class="text-blue">BILLING AND COLLECTION CONTACT DETAILS</label>
            </h4>
          </div>
          <div class="col-xs-6">
            <div class="form-group text-right">
              <button class="btn btn-sm btn-primary" ng-click="addCollectionContact()">
                <i class="fa fa-plus"></i> Add
              </button>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered" style="min-width: 2500px !important;">
            <thead>
              <tr class="bg-gray">
                <th>Contact Person</th>
                <th>Position</th>
                <th>Department</th>
                <th>Billing Address</th>
                <th>Primary Email</th>
                <th>Secondary Email</th>
                <th>Mobile</th>
                <th>Company Mobile</th>
                <th>Landline</th>
                <th>Ext</th>
                <th>Collection Info</th>
                <th>Payment Collection Address</th>
                <th>Collection Schedule</th>
                <th>Remarks</th>
                <th>Special Instruction</th>
                <th>Authorize Signatory/Billed To</th>
                <th>Billing</th>
                <th>Collection of Payment</th>
                <th>2307 Retrieval</th>
                <th>Edit</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-if="company.collections.length == 0">
                <td colspan="18">
                  No Records Found.
                </td>
              </tr>
              <tr ng-repeat="(idx, c) in company.collections">
                <td>@{{ c.contact_person }}</td>
                <td>@{{ c.position }}</td>
                <td>@{{ c.department }}</td>
                <td>@{{ c.billing_address }}</td>
                <td>@{{ c.primary_email }}</td>
                <td>@{{ c.secondary_email }}</td>
                <td>@{{ c.personal_mobile }}</td>
                <td>@{{ c.company_mobile }}</td>
                <td>@{{ c.landline }}</td>
                <td>@{{ c.ext }}</td>
                <td>@{{ c.collection_info }}</td>
                <td>@{{ c.collection_address }}</td>
                <td>@{{ c.collection_schedule }}</td>
                <td>@{{ c.remarks }}</td>
                <td>@{{ c.special_instruction }}</td>
                <td class="text-center">
                  <span class="badge" ng-class="c.billed_to == 1 ? 'bg-blue' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <span class="badge" ng-class="c.billing == 1 ? 'bg-blue' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <span class="badge" ng-class="c.payment_collection == 1 ? 'bg-blue' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <span class="badge" ng-class="c.retrieval == 1 ? 'bg-blue' : 'btn-default'"><i class="fa fa-check"></i></span>
                </td>
                <td class="text-center">
                  <button class="btn btn-xs btn-warning" ng-click="editCollectionContact(idx, c)">
                    <i class="fa fa-edit"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>


      <div class="row">
        <hr>
        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-8">
              <h4 class="v-margin-5">
                <label class="text-blue">HANDLER TRANSACTION RECORDS</label>
              </h4>
            </div>
          </div>
          <table class="table table-bordered">
            <thead>
              <tr class="bg-gray">
                <th>Date</th>
                <th>By</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="(idx, t) in company.handler_transactions">
                <td>@{{ convertDate(t.created_at) | date : 'MMM dd, yyyy hh:mm a'}}</td>
                <td>@{{ t.name }}</td>
                <td>@{{ t.remarks }}</td>
              </tr>
              <tr ng-if="company.handler_transactions.length == 0">
                <td colspan="3" >No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-8">
              <h4 class="v-margin-5">
                <label class="text-blue">FINANCE TRANSACTION RECORDS</label>
              </h4>
            </div>
            <div class="col-xs-4 text-right">
              <button class="btn btn-primary btn-sm" type="button" ng-click="addFinanceTransaction()"><i class="fa fa-plus"></i> Add</button>
            </div>
          </div>
          <table class="table table-bordered">
            <thead>
              <tr class="bg-gray">
                <th>Date</th>
                <th>By</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="(idx, t) in company.finance_transactions">
                <td>@{{ convertDate(t.created_at) | date : 'MMM dd, yyyy hh:mm a'}}</td>
                <td>@{{ t.name }}</td>
                <td>@{{ t.remarks }}</td>
              </tr>
              <tr ng-if="company.finance_transactions.length == 0">
                <td colspan="3" >No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
		</div>
	</div>
  @include('company.modals')
</section>
@endsection