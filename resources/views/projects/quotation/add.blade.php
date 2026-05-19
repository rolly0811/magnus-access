@extends('layouts.admin')
@section('content')
<div ng-controller="companyProjectQuotationController">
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
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-sm">
                                <label for="">Company TIN</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group-sm">
                        <label for="">Authorize Signatory/Bill To:</label>
                        <input type="text" class="form-control input-sm" readonly>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Contact Person</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Position</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group-sm">
                                <label for="">Department</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group-sm">
                        <label for="">Billing Address</label>
                        <input type="text" class="form-control input-sm" readonly>
                    </div>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Email Address</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Mobile</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Landline</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group-sm">
                                <label for="">Ext</label>
                                <input type="text" class="form-control input-sm" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3 text-sm">
                    <div class="form-group-sm">
                        <label for="">Quotation Number</label>
                        <input type="text" class="form-control input-sm" readonly>
                    </div>
                    <div class="form-group">
                        <label for="">Quotation Date</label>
                        <input type="text" class="form-control input-sm" readonly>
                    </div>
                    <div class="text-center">
                        <img src="/template/images/square-logo.png" alt="" width="60%">
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="bg-blue">
                        <th>Item</th>
                        <th>Product Category</th>
                        <th>Particulars</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-if="quotation.items.length == 0 || quotation.items == undefined">
                        <td colspan="4">No Record's Found.</td>
                    </tr>
                    <tr ng-repeat="quotation.items">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" rowspan="3">
                        </td>
                        <td class="text-right text-bold">Subtotal</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="text-right text-bold">Tax</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="text-right text-bold">Total</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <div class="text-xs">
                <label for="">Terms and Condition:</label>
                <ol>
                    <li>This quotation is a contract in which you, the client, Authorizes Magnus Eventus Inc. to perform specific job outlined above. </li>
                    <li>If your company requires Purchase Order, please provide us the details of Purchase Order Number and Purchase Order Amount. No Purchase Order, No Activation. </li>
                    <li>Your signature serves as confirmation of activation of the above stated projects. </li>
                    <li>For PEZA Registered company, failure to submit a copy of your PEZA Certificate with clear details of PEZA NUMBER AND DATE ISSUED will automatically charged with 12% VAT. </li>
                    <li>A separate Statement of Account will be issued. </li>
                    <li>Signature below also confirm that payment made after the due date shall be charged additional 5% of the balance monthly as a penalty charge.</li>
                    <li>Separate SOA will be issued for the penalty charges.</li>
                    <li>If your company will deduct 2307 withholding tax. Kindly provide a copy upon payment.  No 2307, No Official Receipt will be issued</li>
                    <li>Please provide the Billing details needed so you will be billed correctly. Failure to provide information such as PEZA Number and Date Issued you will be charged with 12% VAT on your Statement of Account. </li>
                </ol>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="">Handler Remarks</label>
                        <textarea rows="7" class="form-control input-sm no-resize"></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group text-sm">
                        <table class="custom-table text-bold">
                            <tr>
                                <td>Tax Type:</td>
                                <td><div class="ph-10 bbordered">Vatable</div></td>
                                <td>Peza No:</td>
                                <td><div class="ph-10 bbordered">00001</div></td>
                                <td>Date Issued:</td>
                                <td><div class="ph-10 bbordered">Jan 01, 2021</div></td>
                            </tr>
                            <tr>
                                <td colspan="6">Please indicate the percentage of withholding tax : <span class="ph-10 bbordered">12%</span></td>
                            </tr>
                            <tr>
                                <td colspan="6">Company Required Purchase Order : <span class="bbordered ph-10">Yes</span></td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    Purchase Order Number : <input type="text" ng-model="quotation.po_number">
                                </td>
                                <td colspan="3">
                                    Purchase Order Amount : <input type="text" ng-model="quotation.po_amount">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    Mode of Payment : <span class="bbordered ph-10">Cash</span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    Preferred Billing Delivery : <span class="bbordered ph-10">Email</span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    Terms of Payment : <span class="bbordered ph-10">?</span>
                                </td>
                            </tr>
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
    </div>
  </section>
</div>
@endsection