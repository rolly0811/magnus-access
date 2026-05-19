<div class="row">
    <div class="col-sm-8">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    <input type="text" class="form-control input-sm" ng-model="search.cancelled.company_name" placeholder="Search Company">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <select type="text" class="form-control input-sm" ng-options="c.id as c.name for c in categories" ng-model="search.cancelled.category_id"></select>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="bg-blue">
                <th>Company</th>
                <th>Requested By</th>
                <th>Project Category</th>
                <th class="text-center">Request Details</th>
                <th>Project Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <tr title="@{{ p.company_name }}" ng-repeat="p in cancelled_projects|filter:search.cancelled|limitTo:items:pageObj['cancelled'].offset">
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
                <td>Cancelled</td>
                <td>@{{ p.created_at | date:'MMM dd, yyyy'}}</td>
            </tr>
            <tr ng-if="cancelled_projects.length == 0 || cancelled_projects == undefined">
                <td colspan="7">No Records Found.</td>
            </tr>
        </tbody>
        <tfoot ng-if="Math.ceil((cancelled_projects|filter:search.cancelled).length / items) > 1">
            <tr>
                <td colspan="7">
                    <div class="btn-group pull-right">
                        <button class="btn btn-sm btn-default" ng-click="goToPage('cancelled', 1)" ng-disabled="pageObj['cancelled'].page == 1">
                            <i class="fa fa-fast-backward"></i> First
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="paginate('cancelled', -1)" ng-disabled="pageObj['cancelled'].page == 1">
                            <i class="fa fa-backward"></i> Prev
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="paginate('cancelled', 1)"
                            ng-disabled="pageObj['cancelled'].page >= Math.ceil((cancelled_projects|filter:search.cancelled).length / items)">
                            Next <i class="fa fa-forward"></i>
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="goToPage('cancelled', Math.ceil((cancelled_projects|filter:search.cancelled).length / items))"
                            ng-disabled="pageObj['cancelled'].page >= Math.ceil((cancelled_projects|filter:search.cancelled).length / items)">
                            Last <i class="fa fa-fast-forward"></i>
                        </button>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>