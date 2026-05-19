@extends('layouts.admin')
@section('content')
<section ng-controller="reportController">
  <section class="content-header">
    <h1>
      Finance Reports
    </h1>
    <ol class="breadcrumb">
      <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
      <li class="active">Finance Reports</li>
    </ol>
  </section>
  <section class="content container-fluid">
    <div class="row">
        <div class="col-sm-8">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="box-title">Liquidation Expense Report</div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="small-box bg-yellow">
                                <div class="inner">
                                    <h3>@{{ summary.liquidation.month | number:2}}</h3>
                                    <p>Total Expenses </p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.month == undefined ? 'Loading' : 'Month of ' + summary.current.month }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-orange">
                                <div class="inner">
                                    <h3>@{{ summary.liquidation.quarter | number:2 }}</h3>
                                    <p>Total Expenses </p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.quarter == undefined ? 'Loading' : summary.current.quarter + ' Quarter' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-red">
                                <div class="inner">
                                    <h3>@{{ summary.liquidation.year | number:2 }}</h3>
                                    <p>Total Expenses </p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.year == undefined ? 'Loading' : 'Year ' + summary.current.year }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer text-right">
                    <a href="" class="btn btn-sm btn-default">
                        View Report Details <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Withholding Tax report</h1>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="small-box bg-yellow">
                                <div class="inner">
                                    <h3>@{{ summary.withholding.month.amount == undefined ? 0 : (summary.withholding.month.amount | number:2) }}</h3>

                                    <p>Tax Withheld : @{{ summary.withholding.month.tax == undefined ? 0 : (summary.withholding.month.tax | number:2) }}</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.month == undefined ? 'Loading' : 'Month of ' + summary.current.month }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-orange">
                                <div class="inner">
                                    <h3>@{{ summary.withholding.month.amount == undefined ? 0 : (summary.withholding.month.amount| number:2) }}</h3>

                                    <p>Tax Withheld : @{{ summary.withholding.month.tax == undefined ? 0 : (summary.withholding.month.tax | number:2) }}</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.quarter == undefined ? 'Loading' : summary.current.quarter + ' Quarter' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-red">
                                <div class="inner">
                                    <h3>@{{ summary.withholding.year.amount == undefined ? 0 : (summary.withholding.year.amount | number:2) }}</h3>

                                    <p>Tax Withheld : @{{ summary.withholding.year.tax == undefined ? 0 : (summary.year.tax | number:2) }}</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.year == undefined ? 'Loading' : 'Year ' + summary.current.year }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer text-right">
                    <a href="" class="btn btn-sm btn-default">
                        View Report Details <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Sales Report</h1>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="small-box bg-green">
                                <div class="inner">
                                    <h3>@{{ summary.sales.quarter.all | number:2 }}</h3>

                                    <p>Collected <strong>@{{ summary.sales.quarter.collected | number:2 }}</strong> out of <strong>@{{ summary.sales.quarter.all | number:2 }}</strong></p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.month == undefined ? 'Loading' : 'Month of ' + summary.current.month }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-green">
                                <div class="inner">
                                    <h3>@{{ summary.sales.quarter.all | number: 2 }}</h3>

                                    <p>Collected <strong>@{{ summary.sales.quarter.collected | number: 2 }}</strong> out of <strong>@{{ summary.sales.quarter.all | number: 2 }}</strong></p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.quarter == undefined ? 'Loading' : summary.current.quarter + ' Quarter' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="small-box bg-green">
                                <div class="inner">
                                    <h3>@{{ summary.sales.quarter.all | number:2 }}</h3>

                                    <p>Collected <strong>@{{ summary.sales.year.collected | number:2 }}</strong> out of <strong>@{{ summary.sales.year.all | number:2 }}</strong></p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-rub"></i>
                                </div>
                                <div class="small-box-footer">
                                    @{{ summary.current.year == undefined ? 'Loading' : 'Year ' + summary.current.year }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Expense and Liquidation Categories</h1>
                </div>
                <div class="box-body">
                    <div class="form-group-sm text-right">
                        <button class="btn btn-sm btn-primary" ng-click="saveExpenseNotes()">
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>
                    <textarea rows="3" class="form-control input-sm ng-editor" name="categories" ng-model="notes.expense_notes"></textarea>
                </div>
            </div>
        </div>
    </div>
  </section>
</div>
@endsection