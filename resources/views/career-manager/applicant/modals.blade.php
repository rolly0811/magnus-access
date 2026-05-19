    <!-- Modal -->
    <div id="modalTransaction" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Transaction Details</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Date</label>
                                <input type="date" class="form-control input-sm" ng-model="transaction.transaction_date">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Career-Manager</label>
                                <input type="text" class="form-control input-sm" readonly value="{{ Auth::user()->name }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Call Status</label>
                                <select class="form-control input-sm" 
                                    ng-model="transaction.call_status"
                                    ng-options="c as c for c in call_status_list"></select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Other Indutry</label>
                                <input type="text" class="form-control input-sm" ng-model="transaction.other_industry">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="checkbox" 
                            ng-model="transaction.with_cc" 
                            ng-true-value="1" 
                            ng-false-value="0"> <label class="vertical-top">With CC</label>
                    </div>
                    <div class="form-group">
                        <label for="">CM Progress</label>
                        <select class="form-control input-sm" 
                            ng-model="transaction.cm_progress" 
                            ng-options="r as r for r in progress_remarks"></select>
                    </div>
                    <div class="form-group">
                        <label for="">Career Manager Remarks</label>
                        <textarea class="form-control input-sm" ng-model="transaction.remarks"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-click="saveTransaction()">
                        <i class="fa fa-check"></i> Save
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="modalCompanies" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Companies</h4>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow:auto;">
                    <table class="table table-bordered">
                        <tr>
                            <th>Company</th>
                            <th>Add</th>
                        </tr>
                        <tr ng-repeat="(idx, c) in companies">
                            <td>@{{ c.company_name }}</td>
                            <td>
                                <button class="btn btn-xs btn-primary" ng-click="shareToCompany(idx, c)" ng-disabled="c.share_id > 0">
                                    <i class="fa fa-share"></i> Share
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Date	Career Manager	Event ID	Company	Name	Email	Contact Number	Job Vacancy	CM Endorsement	Date Time TA	Progress	Final Status	Date Hired	Links -->
    <div id="modalApplication" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Application Details</h4>
                </div>
                <div class="modal-body">
                    <form name="applicationForm">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Event ID </label>
                                    <select name="event_id" class="form-control input-sm" 
                                        required 
                                        ng-model="application.event_id"
                                        ng-options="e.id as e.event_id for e in virtual_events"
                                        ng-change="getCompaniesByEvent(application.event_id)"></select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Company </label>
                                    <select name="project_id" class="form-control input-sm" 
                                        required 
                                        ng-model="application.project_id"
                                        ng-options="c.id as c.company_name2 for c in event_participants"
                                        ng-change="getJobVacanciesByProject(application.project_id)"></select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Job Title</label>
                            <select name="job_vacancy_id" class="form-control input-sm" 
                                required 
                                ng-model="application.job_vacancy_id"
                                ng-options="v.id as v.job_title for v in job_vacancies"></select>
                        </div>
                        <div class="form-group">
                            <label for="">Career Manager Endorsement</label>
                            <textarea ng-model="application.cm_endorsement" class="form-control input-sm"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-primary" ng-disabled="!applicationForm.$valid" ng-click="saveApplication()">
                        <i class="fa fa-check"></i> Submit
                    </button>
                </div>
            </div>
        </div>
    </div>