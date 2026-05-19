@extends('layouts.admin')
@section('content')
<section ng-controller="salesReportController">
    <section class="content-header">
        <h1>
            Sales Report
        </h1>
        <ol class="breadcrumb">
            <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
            <li class="active">Sales Report</li>
        </ol>
    </section>
    <section class="content container-fluid">
        <div class="box box-primary">
            <div class="box-header with-border">
                <div class="row">
                    <div class="col-sm-8">
                        <h1 class="box-title vertical-middle">
                            <i class="fa fa-cog fa-spin" ng-if="loading_summary"></i> @{{ loading_summary ? 'Loading Summary' : 'Summary' }}
                        </h1>
                    </div>
                    <div class="col-sm-4 text-right">
                        <button class="btn btn-sm btn-default" ng-click="show_summary = !show_summary">
                            <i class="fa" ng-class="show_summary ? 'fa-eye-slash' : 'fa-eye'"></i> @{{ show_summary ? 'Hide' : 'Show' }} Summary
                        </button>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-horizontal">
                            <div class="form-group">
                                <label for="" class="control-label col-sm-2 col-xs-4">Filter By</label>
                                <div class="col-sm-10 col-xs-8">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <select class="form-control input-sm" ng-options="o as o for o in ['Month', 'Quarter', 'Year']" ng-model="filter.filter_by"></select>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="row">
                                                <div class="col-sm-6" ng-if="filter.filter_by != 'Year'">
                                                    <select class="form-control input-sm" 
                                                        ng-if="filter.filter_by == 'Month'"
                                                        ng-options="m.id as m.full for m in months" 
                                                        ng-model="filter.month"></select>
                                                    <select class="form-control input-sm" 
                                                        ng-if="filter.filter_by == 'Quarter'"
                                                        ng-options="q as q for q in quarters" 
                                                        ng-model="filter.quarter"></select>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="input-group">
                                                        <select class="form-control input-sm" 
                                                            ng-options="y as y for y in years" 
                                                            ng-model="filter.year"></select>
                                                        <div class="input-group-btn">
                                                            <button class="btn btn-sm btn-default" ng-click="filterResult()">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="summary" ng-if="show_summary">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <div class="scrollable" style="max-height: 120px;">
                                    <table class="table table-bordered text-sm">
                                        <tbody>
                                            <tr class="bg-gray">
                                                <th>Name</td>
                                                <th>Total Sales</td>
                                                <th>Collected</td>
                                                <th>For Collection</th>
                                            </tr>
                                            <tr ng-repeat="h in handlers|orderBy:total_sales">
                                                <td>@{{ h.name }}</td>
                                                <td>@{{ h.total_sales.toLocaleString() }}</td>
                                                <td>@{{ h.collected.toLocaleString() }}</td>
                                                <td>@{{ h.uncollected.toLocaleString() }}</td>
                                            </tr>
                                            <tr ng-if="handlers.length == 0">
                                                <td colspan="4">No Records Found</td> 
                                            </tr>
                                            <tr ng-if="loading_summary">
                                                <td colspan="4">Calculating...</td> 
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row text-sm">
                                <div class="col-sm-4">
                                    <table class="table table-bordered">
                                        <thead class="bg-blue">
                                            <tr>
                                                <th>Tax Withheld</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>@{{ loading_detailed_summary ? 'Calculating...' : detailed_summary.tax_withheld.toLocaleString() }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-4">
                                    <table class="table table-bordered">
                                        <thead class="bg-red">
                                            <tr>
                                                <th colspan="2">Overdue</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>@{{ loading_detailed_summary ? 'Calculating...' : detailed_summary.overdue.qty }}</td>
                                                <td>@{{ loading_detailed_summary ? 'Calculating...' : detailed_summary.overdue.amount.toLocaleString() }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <table class="table table-bordered text-sm table-striped">
                            <tr class="text-bold">
                                <td colspan="2"></td>
                                <td colspan="2" class="bg-blue">Total</td>
                                <td class="bg-blue">Tax Type</td>
                                <td class="bg-blue"></td>
                                <td class="bg-blue" colspan="2">Collected Sales Amount on OR</td>
                                <td class="bg-blue" colspan="2">2307 Collected</td>
                                <td class="bg-blue" colspan="2">For Collection</td>
                                <td class="bg-blue" colspan="2">2307 For Collection</td>
                                <td class="bg-blue" colspan="2">Collected Sales AR</td>
                                <td class="bg-blue" colspan="2">For AR Collection</td>
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Subtotal</td>
                                <td class="bg-gray">12% VAT</td>
                                <td class="bg-gray">Total Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                                <td class="bg-gray">Qty</td>
                                <td class="bg-gray">Amount</td>
                            </tr>
                            <tr class="bg-yellow text-bold">
                                <td colspan="2">STATEMENT OF ACCOUNT</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td rowspan="3">Official Receipt <br> Issued</td>
                                <td>PEZA</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>NON-VAT SALES</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>VATABLE SALES</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Acknowledgement Receipt</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div><!--Box Body-->
            <div class="box-footer">
                <div class="row">
                    <div class="col-sm-4">
                        Total Sales : <label for="">@{{ loading_summary ? 'Calculating...' : summary.total_sales.toLocaleString() }}</label>
                    </div>
                    <div class="col-sm-4">
                        Total Amount Collected : <label for="">@{{ loading_summary ? 'Calculating...' : summary.total_collection.toLocaleString() }}</label>
                    </div>
                    <div class="col-sm-4">
                        Total Amount TO BE Collected : <label for="">@{{ loading_summary ? 'Calculating...' : summary.total_balance.toLocaleString() }}</label>
                    </div>
                </div>
            </div><!--Box Footer-->
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <div class="row">
                    <div class="col-sm-8">
                        <h1 class="box-title vertical-middle">Sales Transaction Records</h1>
                    </div>
                    <div class="col-sm-4 text-right">
                        <button class="btn btn-sm" ng-click="filterByFcode('O')" ng-class="filter.fcode == 'O' ? 'btn-primary' : 'btn-default'">O</button>
                        <button class="btn btn-sm" ng-click="filterByFcode('A')" ng-class="filter.fcode == 'A' ? 'btn-primary' : 'btn-default'">A</button>
                    </div>
                </div>
            </div>
            <div class="box-body">

                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#collected">Collected</a></li>
                    <li><a data-toggle="tab" href="#uncollected">Uncollected</a></li>
                </ul>

                <div class="tab-content">
                    <div id="collected" class="tab-pane fade in active padding-10 bordered no-border-top">
                        <div class="form-group text-right">
                            <button class="btn btn-sm btn-success" ng-click="exportSalesReport()"><i class="fa fa-file-excel-o"></i> Export to Excel</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-sm" style="width: 1800px;">
                                <thead>
                                    <tr class="bg-blue">
                                        <th>FCode</th>
                                        <th>Month</th>
                                        <th>Collection Date</th>
                                        <th>SOA Date</th>
                                        <th>Company</th>
                                        <th>TIN</th>
                                        <th>Project Category</th>
                                        <th>Generated Code</th>
                                        <th></th>
                                        <th></th>
                                        <th colspan="2">Official Receipt</th>
                                        <th>Vatable Sales</th>
                                        <th colspan="3">PEZA</th>
                                        <th>Non-VAT Sales</th>
                                        <th colspan="2">BIR 2307</th>
                                    </tr>
                                    <tr class="bg-gray">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>Subtotal</th>
                                        <th>Tax</th>
                                        <th>Amount</th>
                                        <th>Number</th>
                                        <th></th>
                                        <th>PEZA Sales</th>
                                        <th>PEZA Number</th>
                                        <th>Date Released</th>
                                        <th></th>
                                        <th>Amount</th>
                                        <th>Remarks/Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="s in sales.collected">
                                        <td>@{{ s.fcode }}</td>
                                        <td>@{{ s.collection_month }}</td>
                                        <td>@{{ s.date_collected }}</td>
                                        <td ng-class="s.overdue ? 'text-red' : ''">@{{ s.soa_due_date }}</td>
                                        <td><a href="/companies/details?id=@{{ s.company_id }}" target="_self">@{{ s.company_name }}</a></td>
                                        <td>@{{ s.tin }}</td>
                                        <td>@{{ s.category }}</td>
                                        <td>@{{ s.generated_code }}</td>
                                        <td>@{{ s.subtotal.toLocaleString() }}</td>
                                        <td>@{{ s.tax.toLocaleString() }}</td>
                                        <td>@{{ s.amount_collected.toLocaleString() }}</td>
                                        <td>@{{ s.or_number }}</td>
                                        <td>@{{ s.total }}</td>
                                        <td>@{{ valid_peza ? s.subtotal.toLocaleString() : '' }}</td>
                                        <td>@{{ valid_peza ? s.peza_cert : '' }}</td>
                                        <td>@{{ valid_peza ? s.peza_date : '' }}</td>
                                        <td>@{{ s.tax_type == 2 ? s.total : '' }}</td>
                                        <td>@{{ s.amount_2307 }}</td>
                                        <td>@{{ s.finance_remarks }}</td>
                                    </tr>
                                    <tr ng-if="sales.collected.length == 0 || sales.collected == undefined">
                                        <td colspan="19">No Records Found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="uncollected" class="tab-pane fade padding-10 bordered no-border-top">
                        <div class="form-group form-group text-right">
                            <button class="btn btn-sm btn-success"><i class="fa fa-file-excel-o"></i> Export to Excel</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-sm" style="width: 1800px;">
                                <thead>
                                    <tr class="bg-yellow">
                                        <th>FCode</th>
                                        <th>Month</th>
                                        <th>Activation Date</th>
                                        <th>SOA Date</th>
                                        <th>Company</th>
                                        <th>TIN</th>
                                        <th>Project Category</th>
                                        <th>Generated Code</th>
                                        <th></th>
                                        <th></th>
                                        <th colspan="2">Official Receipt</th>
                                        <th>Vatable Sales</th>
                                        <th colspan="3">PEZA</th>
                                        <th>Non-VAT Sales</th>
                                        <th colspan="2">BIR 2307</th>
                                    </tr>
                                    <tr class="bg-gray">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>Subtotal</th>
                                        <th>Tax</th>
                                        <th>Amount</th>
                                        <th>Number</th>
                                        <th></th>
                                        <th>PEZA Sales</th>
                                        <th>PEZA Number</th>
                                        <th>Date Released</th>
                                        <th></th>
                                        <th>Amount</th>
                                        <th>Remarks/Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="s in sales.uncollected">
                                        <td>@{{ s.fcode }}</td>
                                        <td>@{{ s.activation_month }}</td>
                                        <td>@{{ s.activation_date }}</td>
                                        <td ng-class="s.overdue ? 'text-red' : ''">@{{ s.soa_due_date }}</td>
                                        <td><a href="/companies/details?id=@{{ s.company_id }}" target="_self">@{{ s.company_name }}</a></td>
                                        <td>@{{ s.tin }}</td>
                                        <td>@{{ s.category }}</td>
                                        <td>@{{ s.generated_code }}</td>
                                        <td>@{{ s.subtotal.toLocaleString() }}</td>
                                        <td>@{{ s.tax.toLocaleString() }}</td>
                                        <td>@{{ s.amount_collected.toLocaleString() }}</td>
                                        <td>@{{ s.or_number }}</td>
                                        <td>@{{ s.total }}</td>
                                        <td>@{{ valid_peza ? s.subtotal.toLocaleString() : '' }}</td>
                                        <td>@{{ valid_peza ? s.peza_cert : '' }}</td>
                                        <td>@{{ valid_peza ? s.peza_date : '' }}</td>
                                        <td>@{{ s.tax_type == 2 ? s.total : '' }}</td>
                                        <td>@{{ s.amount_2307 }}</td>
                                        <td>@{{ s.finance_remarks }}</td>
                                    </tr>
                                    <tr ng-if="sales.uncollected.length == 0 || sales.uncollected == undefined">
                                        <td colspan="19">No Records Found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    
</section>
@endsection