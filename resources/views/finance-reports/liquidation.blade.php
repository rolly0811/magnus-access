@extends('layouts.admin')
@section('content')
<section ng-controller="liquidationController">
    <section class="content-header">
        <h1>
            Liquidation and Expenses Report
        </h1>
        <ol class="breadcrumb">
        <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
        <li class="active">Liquidation and Expenses Report</li>
        </ol>
    </section>
    <section class="content container-fluid">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Summary</h1>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-horizontal">
                                    <div class="form-group">
                                        <label class="control-label col-xs-6">Filter By</label>
                                        <div class="col-xs-6">
                                            <select class="form-control input-sm" 
                                                ng-model="filter_by" 
                                                ng-change="changeFilter(filter_by)"
                                                ng-options="f as f for f in filter_options"></select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="row">
                                    <div class="col-sm-6" ng-if="filter_by =='All'">
                                        <button class="btn btn-default btn-sm" ng-click="filterData()">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-sm-6" ng-if="filter_by =='Month'">
                                        <select class="form-control input-sm" ng-options="m.id as m.month for m in months" ng-model="filter.month"></select>
                                    </div>
                                    <div class="col-sm-6" ng-if="filter_by =='Quarter'">
                                        <select class="form-control input-sm" ng-options="q as q for q in quarters" ng-model="filter.quarter"></select>
                                    </div>
                                    <div class="col-sm-6" ng-if="filter_by != 'All'">
                                        <div class="input-group">
                                            <select class="form-control input-sm" ng-options="y as y for y in years" ng-model="filter.year"></select>
                                            <div class="input-group-btn">
                                                <button class="btn btn-sm btn-default" ng-click="filterData()">
                                                    <i class="fa fa-search"></i> Filter
                                                </button>   
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 text-right">
                       <h3 class="no-margin text-blue"> <strong>Total : @{{ overall_total == undefined ? 0 :( overall_total | number : 2) }}</strong></h3>
                    </div>
                </div>
                <div class="row">
                    <hr class="no-margin-top" />
                </div>
                <div class="row">
                    <div class="col-sm-3 col-md-3" ng-repeat="d in expense_descriptions">
                        <div class="form-group">
                            <!-- <label for="">@{{ s.description }} : </label> @{{ s.total_amount.toFixed(2) }} -->
                            <div class="input-group">
                                <div class="input-group-btn">
                                    <button class="btn btn-md" 
                                        ng-click="d.enabled = !d.enabled"
                                        ng-class="d.enabled ? 'btn-primary' : 'btn-default'">
                                        <i class="fa fa-check"></i> @{{ d.id }}
                                    </button>
                                </div>
                                <div class="input-group-addon" title="@{{ d.description }}">@{{ d.description.length >25 ? d.description.substring(0, 25) + '...' : d.description }}</div>
                                <div class="form-control" readonly>
                                    @{{ summary[d.id] ? (summary[d.id] | number:2) : 0 }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box box-primary">
            <div class="box-body">
                <div class="alert alert-success" ng-if="notification">
                    <a href="" class="close" data-dismiss="alert">&times;</a>
                    @{{ notification }}
                </div>
                <div class="row">
                    <div class="col-sm-8">
                        <div class="form-group">
                            <button class="btn btn-sm btn-warning" ng-click="viewReceipts()">
                                <i class="fa fa-folder"></i> Receipts
                            </button>
                        </div>
                        <!-- <div class="row">
                            <div class="col-sm-4">
                                <div class="form-horizontal">
                                    <div class="form-group">
                                        <label for="" class="control-label col-xs-2">From</label>
                                        <div class="col-xs-10">
                                            <input type="date" class="form-control input-sm" ng-model="filter.from">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-horizontal">
                                    <div class="form-group">
                                        <label for="" class="control-label col-xs-2">To</label>
                                        <div class="col-xs-10">
                                            <input type="date" class="form-control input-sm" ng-model="filter.to">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <button class="btn btn-default btn-sm">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group-sm text-right">
                            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i> Add Record</button>
                            <button class="btn btn-success btn-sm" ng-click="openImportModal()"><i class="fa fa-upload"></i> Import from Excel</button>
                            <button class="btn btn-success btn-sm" ng-click="openExportModal()"><i class="fa fa-download"></i> Export to Excel</button>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr class="bg-blue">
                            <th>Month</th>
                            <th>Date</th>
                            <th>Receipt Issuer</th>
                            <th>TIN Number</th>
                            <th>Address</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Receipt Number</th>
                            <th>Receipt Type</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr ng-repeat="l in liquidations|limitTo:items:offset">
                            <td>@{{ l.month_year }}</td>
                            <td>@{{ l.receipt_date }}</td>
                            <td>@{{ l.company.length > 20 ? l.company.substring(0, 20) : l.company }}</td>
                            <td>@{{ l.tin_number }}</td>
                            <td title="@{{ l.address }}">@{{ l.address.length > 50 ? l.address.substring(0, 50) + '...' : l.address }}</td>
                            <td title="@{{ l.description }}">@{{ l.description.length > 15 ? l.description.substring(0,15) + '...' : l.description }}</td>
                            <td>@{{ l.amount | number:2 }}</td>
                            <td>@{{ l.or_number }}</td>
                            <td>@{{ l.receipt_type }}</td>
                            <td>@{{ l.remarks }}</td>
                            <td>
                                <button class="btn btn-xs btn-warning" ng-click="editRecord(l)"><i class="fa fa-edit"></i></button>
                                <button class="btn btn-xs btn-danger" ng-click="deleteRecord(l)"><i class="fa fa-close"></i></button>
                            </td>
                        </tr>
                        <tr ng-if="liquidations.length == 0 || liquidations == undefined">
                            <td colspan="9">No Records Found.</td>
                        </tr>
                    </tbody>
                    <tfoot ng-if="Math.ceil(liquidations.length / items) > 1">
                        <tr>
                            <td colspan="9">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label style="vertical-align:middle;" class="text-blue">@{{ liquidations.length }} Total Items | </label>
                                        <label style="vertical-align:middle;">Page @{{ page }} out of @{{ Math.ceil(liquidations.length / items) }}</label>
                                    </div>
                                    <div class="col-sm-6 text-right">
                                        <div class="btn-group">
                                            <button class="btn btn-default btn-sm" 
                                                ng-disabled="page == 1"
                                                ng-click="goToFirst()">
                                                <i class="fa fa-fast-backward"></i> First
                                            </button>
                                            <button class="btn btn-default btn-sm" 
                                                ng-click="paginate(-1)"
                                                ng-disabled="page == 1">
                                                <i class="fa fa-backward"></i> Prev
                                            </button>
                                            <button class="btn btn-default btn-sm" 
                                                ng-disabled="page >= Math.ceil(liquidations.length / items)"
                                                ng-click="paginate(+1)">
                                                Next <i class="fa fa-forward"></i> 
                                            </button>
                                            <button class="btn btn-default btn-sm" 
                                                ng-click="goToLast()"
                                                ng-disabled="page >= Math.ceil(liquidations.length / items)">
                                                Prev <i class="fa fa-fast-forward"></i> 
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

  <!-- Modal -->
    <div id="expenseModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Liquidation Details</h4>
                </div>
                <div class="modal-body">
                    <form name="expenseForm">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Month Encoded</label>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <select ng-model="expense.month" ng-options="m.id as m.month for m in months" class="form-control input-sm"></select>
                                        </div>
                                        <div class="col-sm-6">
                                            <select ng-model="expense.year" ng-options="y as y for y in years" class="form-control input-sm"></select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Date</label>
                                    <input type="date" class="form-control input-sm" ng-model="date" ng-change="selecteDate(date)" ng-required="true">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Quarter</label>
                                    <select class="form-control input-sm" 
                                        ng-model="expense.quarter" 
                                        ng-options="q as q for q in quarters">
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Company</label>
                            <input type="text" class="form-control input-sm" ng-model="expense.company" placeholder="Enter Company Name" ng-required="true">
                        </div>
                        <div class="form-group">
                            <label for="">Address</label>
                            <input type="text" class="form-control input-sm" ng-model="expense.address" placeholder="Enter Company Address" ng-required="true">
                        </div>
                        <div class="form-group">
                            <label for="">TIN</label>
                            <input type="text" class="form-control input-sm" ng-model="expense.tin_number" placeholder="Enter Tax Identification Number" ng-required="true">
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">OR Number</label>
                                    <input type="text" class="form-control input-sm" ng-model="expense.or_number" placeholder="Enter OR Number" ng-required="true">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Type of Receipt</label>
                                    <select class="form-control input-sm" ng-options="r as r for r in receipt_types" ng-model="expense.receipt_type" ng-required="true"></select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Description</label>
                            <div class="input-group">
                                <select class="form-control input-sm" ng-options="d.id as d.description for d in expense_descriptions" ng-model="expense.description_id"></select>
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-default" type="button" ng-click="showDescriptionList()">
                                        <i class="fa fa-list"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Amount</label>
                            <input type="number" class="form-control input-sm" ng-model="expense.amount" placeholder="Enter the amount"  ng-required="true">
                        </div>

                        <div class="form-group">
                            <label for="">Remarks</label>
                            <textarea type="text" class="form-control input-sm" ng-model="expense.remarks" placeholder="Enter Remarks"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" ng-click="saveExpense()" ng-disabled="!expenseForm.$valid">
                        <i class="fa fa-check"></i> Submit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="descriptionsModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Descriptions</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control input-sm" ng-model="description" placeholder="Enter Description">
                            <div class="input-group-btn">
                                <button class="btn btn-sm btn-primary" ng-click="addDescription(description)"><i class="fa fa-plus"></i></button>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered text-sm">
                        <thead>
                            <tr>
                                <th class="text-center">Code</th>
                                <th>Description</th>
                                <th style="width:15px;">Del</th>
                            </tr>
                        </thead>
                        <tr ng-repeat="(idx,e) in expense_descriptions">
                            <td class="text-center">@{{ e.id }}</td>
                            <td>@{{ e.description }}</td>
                            <td>
                                <button class="btn btn-xs btn-danger" ng-click="deleteDescription(e.id, idx)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="exportModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Export Details</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr ng-repeat="(idx,t) in export_parameters">
                            <td>
                                <button class="btn btn-xs" ng-click="toggleParameter(idx, t.include)" ng-class="t.include ? 'btn-primary' : 'btn-default'">
                                    <i class="fa fa-check"></i>
                                </button>
                            </td>
                            <td>@{{ t.parameter }}</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" ng-click="exportData()" ng-disabled="exporting">
                        <i class="fa" ng-class="exporting ? 'fa-spinner fa-spin' : 'fa-check'"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="importModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Export Details</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="file" class="form-control" file-model="file">
                        <div class="text-right">
                            <small>
                                <a href="/uploads/sample/liquidations.xlsx">Download Sample Format</a>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" ng-click="importData()" ng-disabled="importing">
                        <i class="fa" ng-class="importing ? 'fa-spin fa-spinner' : 'fa-check'"></i> Import
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="modalFiles" class="modal fade" role="dialog">
        <div class="modal-dialog modal-md">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Uploaded Files</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 120px;" class="text-center bg-orange">
                                        Year
                                    </th>
                                    <th rowspan="@{{ years.length + 1 }}" class="bg-gray relative">
                                        <table class="custom-table font-weight-normal">
                                            <tr ng-repeat="(idx, f) in files">
                                                <td>
                                                    <i class="fa fa-file-pdf-o text-red"></i> &nbsp;
                                                    <a title="@{{ f.file_name }}" target="_blank" href="/uploads/liquidations/@{{ f.year }}/@{{ f.file_name }}">
                                                        @{{ f.file_name.length > 30 ? f.file_name.substring(0, 30) + '...' : f.file_name }}
                                                    </a>
                                                </td>
                                                <td>@{{ f.date_uploaded }}</td>
                                                <td class="text-right" style="width:40px;">
                                                    <a class="text-red pointer" ng-click="deleteFile(idx, f)">Delete</a>
                                                </td>
                                            </tr>
                                        </table>

                                        <button
                                            class="btn btn-default floating-button bottom-right" 
                                            ng-disabled="uploading_file" 
                                            ng-click="openReceiptSelector()">
                                            <i class="fa" ng-class="uploading_file ? 'fa-spinner fa-spin' : 'fa-upload'"></i> Upload File
                                        </button>
                                    </th>
                                </tr>
                                <tr ng-repeat="y in years">
                                    <td  class="pointer"
                                        ng-click="getExpenseFileByYear(y)" 
                                        ng-class="y == current_year ? 'text-bold active' : 'text-gray'">
                                        <i ng-class="y == current_year ? 'text-orange' : 'text-gray'"  class="fa fa-folder"></i>&emsp; @{{ y }}
                                    </td>
                                </tr>
                            </table>

                            <input type="file" style="display:none;" id="file-receipts" file-model="receipt" accept="application/pdf">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
</section>
@endsection