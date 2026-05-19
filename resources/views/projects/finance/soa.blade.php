@extends('layouts.admin')
@section('content')
<div ng-controller="SOAController">
  <!-- <section class="content-header">
    <h1>
      @{{ company.company_name }}
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li><a href="/companies/details?id=@{{company.id}}"> @{{ company.company_name }}</a></li>
      <li class="active">Projects</li>
    </ol>
  </section> -->

  <!-- Main content -->
    <section class="content container-fluid">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">MAGNUS EVENTUS INC. STATEMENT OF ACCOUNT</h1>
            </div>
            <div class="box-body">
                <div class="row">
                <div class="col-sm-9 text-sm">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Company Name</label>
                                <input type="text" class="form-control input-sm" readonly ng-model="soa.company_name">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Company TIN</label>
                                <input type="text" class="form-control input-sm" readonly ng-model="soa.tin">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Authorize Signatory/Bill To:</label>
                                <input type="text" ng-model="soa.authorized_signatory" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Position</label>
                                <input type="text" ng-model="soa.position" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Department</label>
                                <input type="text" class="form-control input-sm" ng-model="soa.department" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="form-group-sm">
                                <label for="">Billing Address</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="soa.billing_address">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Business Style</label>
                                <input type="text" class="form-control input-sm"  ng-model="soa.business_style">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Email Address</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="soa.primary_email">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Mobile</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="soa.personal_mobile">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Landline</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="soa.landline">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Ext</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="soa.ext">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Contact Person</label>
                                <select class="form-control input-sm" ng-options="d.id as d.contact_person for d in directory_summary" 
                                    ng-model="soa.biller_id"></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 text-sm">
                    <div class="form-group-sm">
                        <label for="">SOA Number</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="soa.soa_number">
                    </div>
                    <div class="form-group-sm">
                        <label for="">SOA Date</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="soa.soa_date">
                    </div>
                    <div class="form-group-sm">
                        <label for="">Due Date</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="soa.soa_due_date">
                    </div>
                    <div class="text-center">
                        <img src="/template/images/square-logo.png" alt="" height="100">
                    </div>
                </div>
                </div>
                <!-- End of SOA -->
                <div class="divider"></div>
                <!-- start of quotation -->
                <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                    <label>Quotation Number</label>
                    <input type="text" class="form-control input-sm" readonly ng-model="soa.quotation_number">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                    <label>Tax Type</label>
                    <input type="text" class="form-control input-sm" readonly ng-model="taxtypes[soa.tax_type]">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>withholding Tax Deduction (%)</label>
                        <div class="form-control input-sm" readonly>
                            @{{ soa.will_deduct }}%
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                    <label>PO Number</label>
                    <input type="text" class="form-control input-sm" ng-model="soa.po_number">
                    </div>
                </div>
                </div>

                <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                    <label>Quotation Date</label>
                    <input type="text" class="form-control input-sm" readonly ng-model="soa.quotation_date">
                    </div>
                </div>
                <div class="col-sm-3" ng-if="soa.tax_type == 2">
                    <div class="form-group">
                    <label>Peza Number</label>
                    <input type="text" class="form-control input-sm" readonly ng-model="soa.certificate_number">
                    </div>
                </div>
                <div class="col-sm-3" ng-if="soa.tax_type == 2">
                    <div class="form-group">
                        <label>Peza Date Issued</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="soa.peza_date">
                        @{{ soa.certificate_issue_date }} to @{{ soa.certificate_exp_date }}
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-grou">
                    <label>PO Amount</label>
                        <input type="text" class="form-control input-sm" ng-model="soa.po_amount">
                    </div>
                </div>
                </div>

                <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                    <label>Handler</label>
                    <input type="text" class="form-control input-sm" readonly>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mode of Payment</label>
                        <div class="form-control input-sm" readonly>
                            @{{ modes[soa.payment_mode] }}
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Notes</label>
                        <input type="text" class="form-control input-sm" ng-model="soa.additional_notes">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-grou">
                    <label>Remaining PO Amount</label>
                    <div class="form-control input-sm" readonly>
                        @{{ soa.po_amount ? (soa.po_amount - (soa.soa_total ? soa.soa_total : 0)).toLocaleString() : '' }}
                    </div>
                    </div>
                </div>
                </div>

                <!-- End of SOA -->
                <div class="divider"></div>

                <div class="form-group">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-blue">
                                <th>Item</th>
                                <th>Product Category</th>
                                <th>Particulars</th>
                                <th style="max-width:300px;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>@{{ soa.category }}</td>
                                <td>
                                    <!-- <div ng-if="soa.category_id == 1">
                                        <div><strong>Event ID : </strong>@{{ event.event_id }}</div>
                                        <div><strong>Event Title : </strong>@{{ event.title }}</div>
                                        <div><strong>Date(s) : </strong>@{{ event.dates }}</div>
                                        <div><strong>Location : </strong>@{{ event.location }}</div>
                                        <div><strong>Package Type : </strong>@{{ event.package_type == 1 ? 'Major Sponsor' : (event.package_type == 2 ? 'Event Partner' : 'Exhibitor') }}</div>
                                    </div> -->
                                    <div ng-bind-html="soa.particulars"></div>
                                </td>
                                <td>
                                    @{{ soa.soa_subtotal | number:2 }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" rowspan="3">
                                </td>
                                <td class="text-right text-bold">Subtotal</td>
                                <td>@{{ soa.soa_subtotal ? (soa.soa_subtotal | number:2) : 0 }}</td>
                            </tr>
                            <tr>
                                <td class="text-right text-bold">Tax <span>@{{ soa.fcode == 'O' ? 12 : 0 }}%</span></td>
                                <td>
                                    @{{ soa.soa_tax ? (soa.soa_tax | number:2) : 0 }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-right text-bold">Total</td>
                                <td>@{{ soa.soa_total ? (soa.soa_total | number:2) : 0 }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="form-group">
                    <label>AMOUNT IN WORDS :</label> <span style="text-transform:uppercase;">@{{ soa.worded_amount }}</span>
                </div>

                <div class="form-group">
                    <ol>
                        <li>Official Receipt will be issued upon release of FULL PAYMENT. </li>
                        <li>If your company will deduct withholding tax please provide us a copy of BIR Form 2307 or Certificate of Creditable Tax Withheld.</li>
                        <li>Signature below also confirm that payment made after the due date, will incur a penalty charge of 5% monthly interest. Separate SOA will be issued for the penalty charges.</li>
                        <li>Please sign and send it back to us via electronic transmission using Magnus Job Fair system.  </li>
                    </ol>                
                </div>
                <div class="row">
                    <div class="col-md-9 col-sm-7">
                        
                    </div>
                    <div class="col-md-3 col-sm-5">
                        <div class="form-group">
                            <label for="">Payment Due Date</label>
                            <div class="input-group">
                                <input type="text" class="form-control input-sm" ng-model="soa.soa_due_date">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-default" ng-click="showDatePicker('soa_due_date')">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-sm-6 form-horizontal">
                                <div class="form-group">
                                    <label class="control-label col-xs-4">FCode:</label>
                                    <div class="col-xs-8">
                                        <input type="text" ng-model="soa.fcode" readonly class="form-control input-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>  
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-sm-6 form-horizontal">
                                <div class="form-group">
                                    <label class="control-label col-xs-4">Prepared By:</label>
                                    <div class="col-xs-8">
                                        <input type="text" class="form-control input-sm" readonly value="{{ Auth::user()->name }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 form-horizontal">
                                <div class="form-group">
                                    <label class="control-label col-xs-4">Finance Head:</label>
                                    <div class="col-xs-8">
                                        <input type="text" class="form-control input-sm" value="Richard Martinez" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
            <div class="box-footer text-right">
                <button class="btn btn-primary" ng-click="submitSOA()" ng-disabled="processing">
                    <i class="fa" ng-class="processing ? 'fa-spinner fa-spin' : 'fa-check'"></i> @{{ processing ? 'Processing' : 'Submit SOA' }}
                </button>
            </div>
        </div>
    </section>
    @include('projects.finance.modals')
</div>
@endsection