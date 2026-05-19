<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="bg-blue">
                <th>Company</th>
                <th>Requested By</th>
                <th>Project Category</th>
                <th class="text-center">Request Details</th>
                <th>Request Status</th>
                <th>Date</th>
                <th style="width:160px;" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr title="@{{ p.company_name }}" ng-repeat="p in project_requests|limitTo:items:pageObj['request'].offset">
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
                <td>@{{ status.request[p.request_status].status }}</td>
                <td>@{{ p.created_at | date:'MMM dd, yyyy'}}</td>
                <td class="text-center">
                    <button ng-if="p.request_status == 4" class="btn btn-xs btn-success" ng-click="acceptProject(p)">
                        <i class="fa fa-check"></i> Accept
                    </button>
                    <button ng-if="p.request_status == 1" class="btn btn-xs btn-primary" ng-click="approveProject(p)">
                        <i class="fa fa-check"></i> Approve
                    </button>
                    <button class="btn btn-xs btn-danger" ng-click="declineProject(p)">
                    <i class="fa fa-ban"></i> Decline
                    </button>
                </td>
            </tr>
            <tr ng-if="project_requests.length == 0 || project_requests == undefined">
                <td colspan="7">No Records Found.</td>
            </tr>
        </tbody>
        <tfoot ng-if="Math.ceil((project_requests|filter:search).length / items) > 1">
            <tr>
                <td colspan="7">
                    <div class="btn-group pull-right">
                        <button class="btn btn-sm btn-default" ng-click="goToPage('request', 1)" ng-disabled="pageObj['request'].page == 1">
                            <i class="fa fa-fast-backward"></i> First
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="paginate('request', -1)" ng-disabled="pageObj['request'].page == 1">
                            <i class="fa fa-backward"></i> Prev
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="paginate('request', 1)"
                            ng-disabled="pageObj['request'].page >= Math.ceil((project_requests|filter:search).length / items)">
                            Next <i class="fa fa-forward"></i>
                        </button>
                        <button class="btn btn-sm btn-default" ng-click="goToPage('request', Math.ceil((project_requests|filter:search).length / items))"
                            ng-disabled="pageObj['request'].page >= Math.ceil((project_requests|filter:search).length / items)">
                            Last <i class="fa fa-fast-forward"></i>
                        </button>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>