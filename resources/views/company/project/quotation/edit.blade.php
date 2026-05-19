@extends('layouts.admin')
@section('content')
<div ng-controller="companyProjectEditQuotationController">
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
            <h1 class="box-title">MAGNUS EVENTUS INC. QUOTATION</h1>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-9 text-sm">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Company Name</label>
                                <input type="text" class="form-control input-sm" ng-model="company.company_name" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Company TIN</label>
                                <input type="text" class="form-control input-sm" ng-model="company.tin" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Authorized Signatory</label>
                                <input type="text" class="form-control input-sm" ng-model="quotation.authorized_signatory" >
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Position</label>
                                <input type="text" class="form-control input-sm" ng-model="quotation.position" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Contact Person</label>
                                <select class="form-control input sm" 
                                    ng-model="quotation.directory_summary_id" 
                                    ng-options="c.id as c.contact_person for c in contact_persons" ng-change="setBillingInfo(contact_person_idx)"></select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Position</label>
                                <input type="text" class="form-control input-sm" readonly ng-model="contact_person_details.position">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Department</label>
                                <input type="text" class="form-control input-sm" readonly ng-model="contact_person_details.department">
                            </div>
                        </div>
                    </div>
                    <div class="form-group-sm">
                        <label for="">Billing Address</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="contact_person_details.branch_address">
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Email Address</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="contact_person_details.primary_email">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Mobile</label>
                                <input type="text" class="form-control input-sm" readonly  ng-model="contact_person_details.personal_mobile">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Landline</label>
                                <input type="text" class="form-control input-sm" readonly ng-model="contact_person_details.landline">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Ext</label>
                                <input type="text" class="form-control input-sm"  ng-model="contact_person_details.ext" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 text-sm">
                    <div class="form-group-sm">
                        <label for="">Quotation Number</label>
                        <input type="text" class="form-control input-sm" readonly ng-model="quotation.quotation_number">
                    </div>
                    <div class="form-group">
                        <label for="">Quotation Date</label>
                        <div class="form-control input-sm" readonly>@{{ dateFormat(quotation.quotation_date) | date : 'MMM dd yyyy' }}</div>
                    </div>
                    <div class="text-center">
                        <img src="/template/images/square-logo.png" alt="" height="100">
                    </div>
                </div>
            </div>

            <div class="divider"></div>
            <form name="itemsForm">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr class="bg-blue">
                            <th>Item</th>
                            <th>Product Category</th>
                            <th style="width:700px;">Particulars</th>
                            <th>Amount @{{ quotation.category_id }} @{{ categories[quotation.category_id] }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                1
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" readonly ng-model="quotation.category">
                            </td>
                            <td>
                                <textarea class="ng-editor"></textarea>
                            </td>
                            <td>
                                <input type="number" class="form-control input-sm" placeholdeder="Enter Amount (required)" ng-model="quotation.subtotal" required ng-change="calculate()">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" rowspan="3">

                            </td>
                            <td class="text-right text-bold">Subtotal</td>
                            <td>@{{ quotation.subtotal | number: 2 }}</td>
                        </tr>
                        <tr>
                            <td class="text-right text-bold">VAT (@{{ quotation.vat }}%)</td>
                            <td>@{{ quotation.tax | number: 2 }}</td>
                        </tr>
                        <tr>
                            <td class="text-right text-bold">Total</td>
                            <td>@{{ quotation.total | number: 2 }}</td>
                        </tr>
                    </tbody>
                </table>
            </form>

            <div class="text-xs">
                <label for="">Terms and Condition:</label>
                <ol>
                    <li>This quotation is a contract in which you, the client, Authorizes Magnus Eventus Inc. to perform specific job outlined above. </li>
                    <li>If your company requires Purchase Order, please provide us the details of Purchase Order Number and Purchase Order Amount. No Purchase Order, No Activation. </li>
                    <li>Your signature serves as confirmation of activation of the above stated projects. </li>
                    <li>For PEZA Registered company, failure to submit a copy of your PEZA Certificate with clear details of PEZA NUMBER AND DATE ISSUED will automatically charged with 12% VAT. </li>
                    <li>A separate Statement of Account will be issued after the project has been activated. </li>
                    <li>Signature below also confirm that payment made after the due date shall be charged additional 5% of the balance monthly as a penalty charge.</li>
                    <li>Separate SOA will be issued for the penalty charges.</li>
                    <li>If your company will deduct 2307 withholding tax. Kindly provide a copy upon payment.  No 2307, No Official Receipt will be issued</li>
                    <li>Please provide the Billing details needed so you will be billed correctly. Failure to provide information such as PEZA Number and Date Issued you will be charged with 12% VAT on your Statement of Account. </li>
                    <li>Signature below confirms acceptance of the Requested Project stated herein.</li>
                </ol>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Handler's Remarks</label>
                        <textarea rows="3" class="form-control input-sm no-resize" ng-model="quotation.remarks"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Request Details</label>
                        <textarea readonly rows="4" class="form-control input-sm no-resize" ng-model="quotation.request_details"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">FCode: </label> 
                                <button class="btn btn-sm text-bold" 
                                    ng-class="quotation.fcode == 'A' ? 'btn-primary' : 'btn-default'" ng-click="updateFCode('A')">A</button> 
                                <button class="btn btn-sm text-bold" 
                                    ng-class="quotation.fcode == 'O' ? 'btn-primary' : 'btn-default'" ng-click="updateFCode('O')">O</button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Handler : </label> {{ Auth::user()->name }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group text-sm">
                        <table class="custom-table text-bold">
                            <tr>
                                <td>Tax Type:</td>
                                <td><div class="ph-10 bbordered">@{{ company.tax_type == 1 ? 'Vatable 12%' : 'Non-Vatable' }}</div></td>
                                <td class="text-right">@{{ company.non_vat_type == 1 ? 'PEZA #:' : (company.non_vat_type == 2 ? 'Tax Excempt #:' : 'BIR Cert #:') }}</td>
                                <td><div class="ph-10 bbordered">@{{ company.tax_type == 2 ? company.certificate_number : 'N/A' }}</div></td>
                                <td class="text-right">Date Issued:</td>
                                <td><div class="ph-10 bbordered">@{{ company.tax_type == 2 ? company.certificate_issue_date : 'N/A' }}</div></td>
                            </tr>
                            <tr>
                                <td colspan="6">Please indicate the percentage of withholding tax : <span class="ph-10 bbordered">@{{ company.will_deduct ? company.will_deduct : 0 }}%</span></td>
                            </tr>
                            <tr>
                                <td colspan="6">Company Required Purchase Order : <span class="bbordered ph-10">Yes</span></td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    Purchase Order Number : <input type="text" style="font-weight:normal; font-size : 11px;" ng-model="quotation.po_number" placeholder="Enter PO Number"/>
                                </td>
                                <td colspan="3">
                                    Purchase Order Amount : <input type="text" style="font-weight:normal; font-size : 11px;" ng-model="quotation.po_amount" placeholder="Enter PO Amount"/>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    Mode of Payment : ______________________________
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    Preferred Billing Delivery : _______________________
                                </td>
                            </tr>
                            <!-- <tr>
                                <td colspan="6">
                                    Terms of Payment : <span class="bbordered ph-10">?</span>
                                </td>
                            </tr> -->
                        </table>
                    </div>

                    <table width="100%" class="custom-table">
                        <tr>
                            <td>AUTHORIZED SIGNATORY:</td>
                            <td style="width: 70%;"></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td class="signature">
                                <table width="100%">
                                    <tr>
                                        <td class="text-center">SIGNATURE OVER PRINTED NAME</td>
                                        <td class="text-center">DATE</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="box-footer text-right">
            <button class="btn btn-primary" ng-disabled="processing || !itemsForm.$valid" ng-click="submitQuotation()">
                <i class="fa  fa-check"></i> Submit Quotation
            </button>
        </div>
    </div>
  </section>
</div>
@endsection