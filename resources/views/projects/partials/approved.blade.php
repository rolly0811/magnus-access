<div class="row">
    <div class="col-sm-8">
        <div class="row">
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm" ng-model="search.approved.company_name">
            </div>
            <div class="col-sm-4">
                <select type="text" class="form-control input-sm" ng-options="c.id as c.name for c in categories" ng-model="search.approved.category_id"></select>
            </div>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm" ng-model="search.approved.event_id_str" placeholder="Search Event ID">
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group text-right">
            <button class="btn btn-sm btn-success" ng-click="exportToExcel('approved')">
                <i class="fa fa-file-excel-o"></i> Export To Excel
            </button>
        </div>
    </div>
</div>
<section class="table-responsive">
    <table class="table table-bordered table-striped" style="min-width: 2800px !important;">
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
                <th class="bg-gray">Project Status</th>
                @if(Auth::user()->account_type == 'admin')
                <th class="text-center bg-gray" style="width:200px;">Action</th>
                @endif
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <th class="text-center bg-gray">Subtotal</th>
                <th class="text-center bg-gray">Total Applications</th>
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
            <tr title="@{{ p.company_name }}" ng-repeat="p in approved_projects|filter:search.approved|limitTo:items:pageObj['approved'].offset">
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
                        <a target="_blank" ng-if="p.quotation_status < 3" href="/companies/projects/quotation/@{{ p.quotation_number }}/details">
                            @{{ p.quotation_number }}
                        </a>
                        <a target="_blank" ng-if="p.quotation_status == 3" href="/companies/projects/quotation/edit?id=@{{ p.id }}">
                            @{{ p.quotation_number }}
                        </a>
                        @if(Auth::user()->account_type == 'admin')
                        <div>
                            <small><a href="javascript:;" class="text-red" ng-click="resetQuotation(p.quotation_number)">Reset</a></small>
                        </div>
                        @endif
                    </span>
                </td>
                <td class="text-center">
                    <div ng-if="p.quotation_number">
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
                    <a  ng-if="!p.signed_quotation" class="btn btn-xs btn-warning btn-block" ng-click="openQuotationModal(p, 'approved')">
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
                            ng-if="!p.generated_code && p.signed_quotation" 
                            class="btn btn-default btn-xs btn-block" ng-click="showCodeGenerator(p)" ng-if="p.quotation_id">
                            <i class="fa fa-cogs"></i> Generate Code
                        </button>
                    </div>
                </td>
                <td>
                    <span class="badge" ng-class="status.project[p.project_status].badge">
                        @{{ status.project[p.project_status].status }}
                    </span>
                </td>
                @if(Auth::user()->account_type == 'admin')
                <td>
                    <button ng-if="p.generated_code" class="btn btn-success btn-xs" ng-click="updateProjectStatus(p, 2)"><i class="fa fa-check"></i> Activate</button>
                    <button ng-if="p.project_status == 1" class="btn btn-danger btn-xs" ng-click="updateProjectStatus(p, 3)"><i class="fa fa-ban"></i> Cancel</button>
                    <button ng-if="p.project_status == 1" class="btn btn-warning btn-xs" ng-click="updateProjectStatus(p, 4)"><i class="fa fa-hand-stop-o"></i> Hold</button>
                </td>
                @endif
                @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'handler')
                <td>
                    @{{ p.quotation_subtotal }}
                </td>
                <td>
                    @{{ p.total_applications }}
                </td>
                @endif
                <td>
                    <a href="/projects/soa/@{{ p.soa_id }}/details" target="_blank">@{{ p.soa_number }}</a>
                    <div ng-if="p.soa_id">
                        <small><a href="javascript:;" class="text-red" ng-click="deleteSOA(p.soa_id, p.soa_number)">Reset</a></small>
                    </div>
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
                    @{{ p.soa_subtotal }}
                </td>
                <td>
                    @{{ p.soa_tax }}
                </td>
                <td>
                    @{{ p.soa_total }}
                </td>
                <td>
                    @{{ p.soa_due_date }}
                </td>
                <td>
                    @{{ p.finance_remarks }}
                </td>
            </tr>
            <tr ng-if="approved_projects.length == 0 || approved_projects == undefined">
                <td colspan="{{ Auth::user()->account_type == 'admin' ? 22 : 21 }}">No Records Found.</td>
            </tr>
        </tbody>            
    </table>
</section>
<div class="row">
    <div class="col-sm-6"></div>
    <div class="col-sm-6">
        <div class="btn-group pull-right" ng-if="Math.ceil(approved_projects.length / items) > 1">
            <button class="btn btn-sm btn-default" ng-click="goToPage('approved', 1)" ng-disabled="pageObj['approved'].page == 1">
                <i class="fa fa-fast-backward"></i> First
            </button>
            <button class="btn btn-sm btn-default" ng-click="paginate('approved', -1)" ng-disabled="pageObj['approved'].page == 1">
                <i class="fa fa-backward"></i> Prev
            </button>
            <button class="btn btn-sm btn-default" ng-click="paginate('approved', 1)"
                ng-disabled="pageObj['approved'].page >= Math.ceil((approved_projects).length / items)">
                Next <i class="fa fa-forward"></i>
            </button>
            <button class="btn btn-sm btn-default" ng-click="goToPage('approved', Math.ceil((approved_projects).length / items))"
                ng-disabled="pageObj['approved'].page >= Math.ceil((approved_projects).length / items)">
                Last <i class="fa fa-fast-forward"></i>
            </button>
        </div>
    </div>
</div>