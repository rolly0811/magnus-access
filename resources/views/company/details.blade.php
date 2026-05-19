@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    About the Company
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
                          <a target="_self" href="/companies/edit/@{{ company.details.id }}"><i class="fa fa-edit"></i> @{{ company.details.company_name }}</a>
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
            <tr>
              <td colspan="2">
                <div class="form-group"><label>Industry</label></div>
                @{{ company.details.industry_id == 35 ? company.details.other_industry : company.details.industry }}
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
                  <strong>TAX EXEMPT CERTIFICATE NUMBER #</strong>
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
                <td><label>COMPANY REQUIRES PURCHASE ORDER:</label></td>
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

          <!-- <div class="scrollable" style="max-height:300px;">
            <div class="row">
              <div class="col-xs-6">
                <h4 class="v-margin-5">
                  <label class="text-blue">USERS</label>
                </h4>
              </div>
              <div class="col-xs-6 text-right">
                <button class="btn btn-primary btn-sm" ng-click="addUser()" type="button"><i class="fa fa-plus"></i> Add</button>
              </div>
            </div>
            <table class="table table-bordered">
              <thead>
                <tr class="bg-gray">
                  <th>Name</th>
                  <th>Email</th>
                  <th class="text-center">Status</th>
                  <th class="text-center" style="width: 100px;">Action</th>
                </tr>
                <tr ng-if="company.users.length == 0 || company.users == undefined">
                  <td colspan="5">No Records Found.</td>
                </tr>
                <tr ng-repeat="(idx,u) in company.users">
                  <td>
                    @{{ u.name }}
                  </td>
                  <td>
                    @{{ u.email }}<br>
                  </td>
                  <td class="text-center">
                    <span class="badge" ng-class="u.status == 'Active' ? 'bg-green' : 'bg-red'">@{{ u.status }}</span>
                  </td>
                  <td class="text-center">
                    <button class="btn btn-xs btn-default" ng-click="sendResetPassword(u)" type="button" title="Send Password Reset Link">
                      <i class="fa fa-refresh"></i>
                    </button>
                    <button class="btn btn-xs btn-warning" ng-click="editUser(idx, u)" type="button" title="Edit Account Details">
                      <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-xs btn-danger" ng-click="removeUser(idx, u)" type="button" title="Delete Account">
                      <i class="fa fa-close"></i>
                    </button>
                  </td>
                </tr>
              </thead>
            </table>
          </div> -->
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
        <div class="col-xs-6 text-right">
          <button class="btn btn-primary btn-sm" type="button" ng-click="addDirectory()"><i class="fa fa-plus"></i> Add</button>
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
              <th style="width: 100px;" class="text-center">Action</th>
              @if(Auth::user()->account_type == 'admin')
              <th style="width: 100px;" class="text-center">Deactivate</th>
              @endif
            </tr>
          </thead>
            <tbody>
            <tr>
              <td colspan="13" ng-if="company.directories.length == 0 || company.directories == undefined">No Records Found.</td>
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
                <td>
                  <button class="btn btn-xs btn-default" title="Send Reset Password Link" ng-click="sendResetPassword(d)"><i class="fa fa-refresh"></i></button>
                  <button class="btn btn-xs btn-warning" title="Edit Directory Summary" ng-click="editDirectory(idx, d)"><i class="fa fa-edit"></i></button>
                  <button class="btn btn-xs btn-danger" title="Delete Directory Summary" ng-click="removeDirectory(idx, d)"><i class="fa fa-close"></i></button>
                </td>
                @if(Auth::user()->account_type == 'admin')
                <td>
                  <button class="btn btn-xs btn-danger" title="Deactivate User Account" 
                    ng-disabled="d.status == 'Deactivated'"
                    ng-click="deactivateDirectory(idx, d.user_id)">
                    <i class="fa fa-lock"></i> Deactivate
                  </button>
                </td>
                @endif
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
          <div class="col-xs-6 text-right">
            <button class="btn btn-primary btn-sm" type="button" ng-click="addCollectionContact()"><i class="fa fa-plus"></i> Add</button>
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
                <th style="width:80px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-if="company.collections.length == 0">
                <td colspan="19">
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
                  <button class="btn btn-xs" ng-class="c.billed_to == 1 ? 'btn-primary' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <button class="btn btn-xs" ng-class="c.billing == 1 ? 'btn-primary' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <button class="btn btn-xs" ng-class="c.payment_collection == 1 ? 'btn-primary' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td class="text-center">
                  <button class="btn btn-xs" ng-class="c.retrieval == 1 ? 'btn-primary' : 'btn-default'"><i class="fa fa-check"></i></button>
                </td>
                <td>
                  <button class="btn btn-xs btn-warning" ng-click="editCollectionContact(idx, c)">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button class="btn btn-xs btn-danger" ng-click="deleteCollectionContact(idx, c)">
                    <i class="fa fa-close"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <div class="row">
        <hr/>
      </div>
      
      <div class="row">
        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-6">
              <h4 class="v-margin-5">
                <label class="text-blue">DOCUMENTS</label>
              </h4>
            </div>
            <div class="col-xs-6 text-right">
              <button class="btn btn-primary btn-sm" type="button" ng-click="addDocument()"><i class="fa fa-plus"></i> Add</button>
            </div>
          </div>
          <table class="table table-bordered table-hover">
            <thead>
              <tr class="bg-gray">
                <th>File Name</th>
                <th>Type</th>
                <!-- <th>Remarks</th> -->
                <th>Date</th>
                <!-- <th>Uploaded By</th> -->
                <th class="text-center" style="width:70px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr class="pointer" 
                ng-class="document_id == d.id ? 'active text-bold' : ''"
                ng-repeat-start="(idx, d) in company.documents" 
                ng-click="viewDocumentDetails(d.id)">
                <td>
                  @{{ d.file_name }}
                </td>
                <td>
                  @{{ d.doc_type }}
                </td>
                <!-- <td>
                  @{{ d.remarks }}
                </td> -->
                <td>
                  @{{ convertDate(d.created_at) | date:'MM/dd/yyyy' }}
                </td>
                <!-- <td>
                  @{{ d.uploaded_by }}
                </td> -->
                <td class="text-center">
                  <a class="btn btn-xs btn-warning" type="button" target="_blank" href="/uploads/company-documents/@{{ d.company_id }}/@{{ d.file_name }}">
                    <i class="fa fa-download"></i>
                  </a>
                  <button class="btn btn-xs btn-danger" type="button" ng-click="deleteDocument(idx, d)">
                    <i class="fa fa-close"></i>
                  </button>
                </td>
              </tr>
              <tr  ng-repeat-end="(idx, d) in company.documents" ng-if="document_id == d.id" ng-class="document_id == d.id ? 'active' : ''">
                <td colspan="4">
                  <table width="100%">
                    <tr>
                      <td style="width : 100px;"><div class="text-blue">Uploaded By : </div></td>
                      <td>@{{ d.uploaded_by }}</td>
                    </tr>
                    <tr>
                      <td style="width : 100px;"><div class="text-blue">Remarks : </div></td>
                      <td>@{{ d.remarks }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr ng-if="company.documents.length == 0 || company.documents == undefined">
                <td colspan="5">No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-6">
              <h4 class="v-margin-5">
                <label class="text-blue">PO Details</label>
              </h4>
            </div>
            <div class="col-xs-6 text-right">
              @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
              <button class="btn btn-sm btn-primary" ng-click="addPODetails()">
                <i class="fa fa-plus"></i> Add
              </button>
              @endif
            </div>
          </div>
          <table class="table table-bordered">
            <thead>
              <tr class="bg-gray">
                <th>PO Number</th>
                <th>Amount</th>
                <th>Date</th>
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <th style="width:80px;">Del</th>
                @endif
              </tr>
            </thead>
            <tbody>
              <tr class="pointer" 
                ng-repeat-start="(idx, p) in company.po_details"
                ng-click="selectedPO = selectedPO == p.id ? null : p.id"
                ng-class="selectedPO == p.id ? 'active' : ''"
                >
                <td>@{{ p.po_number }}</td>
                <td>@{{ p.po_amount }}</td>
                <td>@{{ convertDate(p.po_date) | date : 'MM/dd/yyyy' }}</td>
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <td>
                  <button class="btn btn-xs btn-primary" ng-click="editPODetails(idx, p)">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button class="btn btn-xs btn-danger" ng-click="removePurchaseOrder(idx, p)">
                    <i class="fa fa-close"></i>
                  </button>
                </td>
                @endif
              </tr>
              <tr ng-repeat-end="(idx, p) in company.po_details" ng-if="selectedPO == p.id">
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <td colspan="4">
                  @{{ p.remarks }}
                </td>
                @else
                <td colspan="3">
                  @{{ p.remarks }}
                </td>
                @endif
              </tr>
              <tr ng-if="company.po_details.length == 0">
                <td colspan="3">No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>


      @if(Auth::user()->accout_type != 'company')
      <div class="row">
        <hr>
        <div class="col-sm-6">
          <div class="row">
            <div class="col-xs-8">
              <h4 class="v-margin-5">
                <label class="text-blue">HANDLER TRANSACTION RECORDS</label>
              </h4>
            </div>
            <div class="col-xs-4 text-right">
              <button class="btn btn-primary btn-sm" type="button" ng-click="addHandlerTransaction()"><i class="fa fa-plus"></i> Add</button>
            </div>
          </div>
          <table class="table table-bordered">
            <thead>
              <tr class="bg-gray">
                <th>Date</th>
                <th>By</th>
                <th>Remarks</th>
                <th style="width:70px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="(idx, t) in company.handler_transactions | limitTo:3:tOffset">
                <td>@{{ convertDate(t.created_at) | date : 'MMM dd, yyyy hh:mm a'}}</td>
                <td>@{{ t.name }}</td>
                <td>@{{ t.remarks }}</td>
                <td>
                  <button class="btn btn-xs btn-warning" ng-click="editHandlerTransaction(idx, t)"><i class="fa fa-edit"></i></button>
                  <button class="btn btn-xs btn-danger" ng-click="removeHandlerTransaction(idx, t)"><i class="fa fa-close"></i></button>
                </td>
              </tr>
              <tr ng-if="company.handler_transactions.length == 0">
                <td colspan="4" >No Records Found.</td>
              </tr>
            </tbody>
            <tfoot ng-if="Math.ceil(company.handler_transactions.length / 3) > 1">
              <tr>
                <td colspan="4">
                  <div class="btn-group">
                    <button class="btn btn-xs btn-default" ng-click="tPaginate(-1)" ng-disabled="tPage <= 1">
                      <i class="fa fa-chevron-left"></i> Prev
                    </button>
                    <button class="btn btn-xs btn-default" ng-click="tPaginate(1)" ng-disabled="tPage >= Math.ceil(company.handler_transactions.length / 3)">
                      Next <i class="fa fa-chevron-right"></i> 
                    </button>
                  </div>
                </td>
              </tr>
            </tfoot>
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
              @if(Auth::user()->account_type == 'admin')
              <button class="btn btn-primary btn-sm" type="button" ng-click="addFinanceTransaction()"><i class="fa fa-plus"></i> Add</button>
              @endif
            </div>
          </div>
          <table class="table table-bordered">
            <thead>
              <tr class="bg-gray">
                <th>Date</th>
                <th>By</th>
                <th>Remarks</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="(idx, t) in company.finance_transactions">
                <td>@{{ convertDate(t.created_at) | date : 'MMM dd, yyyy hh:mm a'}}</td>
                <td>@{{ t.name }}</td>
                <td>@{{ t.remarks }}</td>
                <td>
                  <button class="btn btn-xs btn-warning" ng-click="editFinanceTransaction(idx, t)"><i class="fa fa-edit"></i></button>
                  <button class="btn btn-xs btn-danger" ng-click="removeFinanceTransaction(idx, t)"><i class="fa fa-close"></i></button>
                </td>
              </tr>
              <tr ng-if="company.finance_transactions.length == 0">
                <td colspan="4" >No Records Found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      @endif
      
		</div>
	</div>
  @include('company.modals')
</section>
@endsection