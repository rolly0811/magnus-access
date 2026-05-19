<div class="row">
    <div class="col-sm-8">
        <div class="row">
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm" ng-model="search.soa_created.company_name" placeholder="Search Company">
            </div>
            <div class="col-sm-4">
                <select type="text" class="form-control input-sm" ng-model="search.soa_created.category_id">
                    <option ng-value="c.id" ng-repeat="c in categories">@{{ c.id ? c.name : 'All' }}</option>
                </select>
            </div>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm" ng-model="search.soa_created.event_id_str" placeholder="Search Event ID">
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group text-right">
            <button class="btn btn-sm btn-success" ng-click="exportToExcel('soa-created')">
                <i class="fa fa-file-excel-o"></i> Export To Excel
            </button>
        </div>
    </div>
</div>
<section class="table-responsive form-group">
    <table class="table table-bordered table-striped" style="min-width: 2400px !important;">
        <thead>
            <tr>
                <th>Company</th>
                <th>Requested By</th>
                <th>Project Category</th>
                <th class="text-center">Request Details</th>
                <th>Handler</th>
                <th class="bg-blue">Quotation</th>
                <th class="bg-blue">Quotation Status</th>
                <th class="bg-blue">Signed Quotation</th>
                <th class="bg-blue">FCode</th>
                <th class="bg-gray">Generated Code</th>
                <th class="bg-gray">Date</th>
                <th class="bg-gray">Project Status</th>
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <th class="bg-gray">Subtotal</th>
                <th class="bg-gray">Total Applications</th>
                @endif
                <th class="bg-red">SOA Number</th>
                <th class="bg-red">Signed SOA</th>
                <th class="bg-red">Date</th>
                <th class="bg-red">SOA Status</th>
                <th class="bg-red">Subtotal</th>
                <th class="bg-red">Tax</th>
                <th class="bg-red">Total</th>
                <th class="bg-red">Due Date</th>
                <th class="bg-gray">Finance Remarks</th>
            </tr>
        </thead>
        <tbody>
            <tr title="@{{ p.company_name }}" ng-repeat="p in projects|filter:search.soa_created|limitTo:items:pageObj['activated'].offset">
                <td>
                    <a href="/companies/details?id=@{{ p.company_id }}" target="_blank">@{{ p.company_name }}</a>
                </td>
                <td>@{{ p.requested_by }}</td>
                <td title="@{{ p.event_id_str }}">
                    @{{ p.category }}
                    <div><small>@{{ p.event_id_str }}</small></div>
                </td>
                <td class="text-center">
                    <button class="btn btn-default btn-xs" ng-click="viewRequestDetails(p.request_details)">
                        <i class="fa fa-info-circle"></i> View Details
                    </button>
                </td>
                <td>@{{ p.handler_name }}</td>
                <td>
                    <a target="_blank" href="/companies/projects/quotation?id=@{{ p.id }}" class="btn btn-xs btn-default btn-block" ng-if="!p.quotation_id">
                        <i class="fa fa-plus"></i> Create Quotation
                    </a>
                    <span ng-if="p.quotation_id">
                        <a target="_blank" href="/companies/projects/quotation/@{{ p.quotation_number }}/details">
                            @{{ p.quotation_number }}
                        </a>
                        
                    </span>
                </td>
                <td class="text-center">
                    <!-- <a target="_blank" href="/companies/projects/quotation/@{{ p.quotation_number }}/pdf" class="btn btn-xs btn-block" ng-class="status.quotation[p.quotation_status].button" ng-if="p.quotation_id">
                        <i class="fa" ng-class="status.quotation[p.quotation_status].icon">
                            @{{ status.quotation[p.quotation_status].status }}
                        </i>
                    </a> -->
                    <!-- <div class="input-group" ng-if="p.quotation_number">
                        <input type="text" class="form-control input-sm" ng-model="status.quotation[p.quotation_status].status" readonly>
                        <div class="input-group-btn">
                            <a target="_self" href="/companies/projects/quotation/@{{ p.quotation_number }}/details" class="btn btn-sm" ng-class="status.quotation[p.quotation_status].button">
                                <i class="fa" ng-class="status.quotation[p.quotation_status].icon"></i>
                            </a>
                        </div>
                    </div> -->
                    <div ng-if="p.quotation_number">
                        <!-- <a href="/companies/projects/quotation/@{{ p.quotation_number }}/details" class="btn btn-xs btn-block" ng-class="status.quotation[p.quotation_status].button">
                            <i class="fa" ng-class="status.quotation[p.quotation_status].icon"></i> @{{ status.quotation[p.quotation_status].status }}
                        </a> -->
                        <span class="badge" ng-class="status.quotation[p.quotation_status].badge">
                            @{{ status.quotation[p.quotation_status].status }}
                        </span>
                    </div>
                </td>
                <td>
                    <a href="/uploads/projects/@{{ p.id }}/quotation/@{{ p.signed_quotation }}"
                        target="_blank"
                        class="btn btn-xs btn-primary btn-block" ng-if="p.signed_quotation">
                        <i class="fa fa-file-pdf-o"></i> View File
                    </a>
                    @if(Auth::user()->account_type == 'admin')
                    <a  ng-if="!p.signed_quotation" class="btn btn-xs btn-warning btn-block" ng-click="openQuotationModal(p, 'activated')">
                        <i class="fa fa-upload"></i> Upload
                    </a>
                    @endif
                </td>
                <td>
                    <span ng-if="p.quotation_id">@{{ p.fcode }}</span>
                </td>
                <td>
                    <div ng-if="p.quotation_status == 2">
                        <a class="pointer" ng-if="p.generated_code" ng-click="showCodeGenerator(p)">@{{ p.generated_code }}</a>
                        <button
                            ng-if="!p.generated_code" 
                            class="btn btn-default btn-xs btn-block" ng-click="showCodeGenerator(p)" ng-if="p.quotation_id">
                            <i class="fa fa-cogs"></i> Generate Code
                        </button>
                    </div>
                </td>
                <td>
                    @{{ p.activation_date }}
                </td>
                <td>
                    <span class="badge" ng-class="status.project[p.project_status].badge">
                        @{{ status.project[p.project_status].status }}
                    </span>
                </td>
                <td>
                    @{{ p.quotation_subtotal }}
                </td>
                <td>
                    @{{ p.total_applications }}
                </td>
                <td>
                    <a href="/projects/soa/@{{ p.soa_id }}/details" target="_blank">@{{ p.soa_number }}</a>
                    @if(Auth::user()->account_type == 'admin')
                    <div ng-if="p.soa_number">
                        <small><a href="javascript:;" class="text-red" ng-click="deleteSOA(p.soa_id, p.soa_number)">Reset</a></small>
                    </div>
                    @endif
                </td>
                <td>
                    <a ng-if="p.signed_soa" href="/uploads/projects/@{{ p.id }}/soa/@{{ p.signed_soa }}" class="btn btn-xs btn-danger btn-block">
                        <i class="fa fa-file-pdf-o"></i> View File
                    </a>
                </td>
                <td>
                    @{{ p.soa_date }}
                </td>
                <td>
                    <span ng-if="p.soa_id" class="badge" ng-class="p.soa_status == 1 ? 'bg-yellow' : (p.soa_status == 2 ? 'bg-green' : 'bg-red')">
                        @{{ p.soa_status == 1 ? 'Waiting for Approval' : (p.soa_status == 2 ? 'Approved' : 'For Revision') }}
                    </span>
                </td>
                <td>
                    @{{ p.soa_subtotal | number : 2 }}
                </td>
                <td>
                    @{{ p.soa_tax | number : 2 }}
                </td>
                <td>
                    @{{ p.soa_total | number : 2 }}
                </td>
                <td>
                    @{{ p.soa_due_date }}
                </td>
                <td>
                    @{{ p.finance_remarks }}
                </td>
            </tr>
            <tr ng-if="(projects|filter:search.activated).length == 0 || projects == undefined">
                <td colspan="21">No Records Found.</td>
            </tr>
        </tbody>
    </table>
</section>
<div class="row">
    <div class="col-sm-6"></div>
    <div class="col-sm-6">
        <div class="btn-group pull-right">
            <button class="btn btn-sm btn-default" ng-click="goToPage('activated', 1)" ng-disabled="pageObj['activated'].page == 1">
                <i class="fa fa-fast-backward"></i> First
            </button>
            <button class="btn btn-sm btn-default" ng-click="paginate('activated', -1)" ng-disabled="pageObj['activated'].page == 1">
                <i class="fa fa-backward"></i> Prev
            </button>
            <button class="btn btn-sm btn-default" ng-click="paginate('activated', 1)"
                ng-disabled="pageObj['activated'].page >= Math.ceil((projects|filter:search.activated).length / items)">
                Next <i class="fa fa-forward"></i>
            </button>
            <button class="btn btn-sm btn-default" ng-click="goToPage('activated', Math.ceil((projects).length / items))"
                ng-disabled="pageObj['activated'].page >= Math.ceil((projects|filter:search.activated).length / items)">
                Last <i class="fa fa-fast-forward"></i>
            </button>
        </div>
    </div>
</div>