  <!-- Modal -->
  <div id="modalJobVacancy" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Job Vacancy Details</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-8">
              <div class="form-group">
                <label for="">Job Title</label>
                <input type="text" class="form-control input-sm" ng-model="vacancy.job_title"/>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                <label for="">Number of Job Vacancies</label>
                <input type="number" class="form-control input-sm" ng-model="vacancy.job_vacancies">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="">Job Description</label>
            <textarea cols="30" rows="10" class="form-control input-sm" id="editor1"></textarea>
          </div>
          <div class="form-group">
            <label for="">Qualifications</label>
            <textarea cols="30" rows="10" class="form-control input-sm" id="editor2"></textarea>
          </div>
          <div class="form-group">
            <label for="">Compensation and Benefit</label>
            <textarea cols="30" rows="10" class="form-control input-sm" id="editor3"></textarea>
          </div>
          <div class="form-group">
            <input type="checkbox" ng-model="vacancy.status" ng-true-value="1" ng-false-value="0" id="checkbox" style="vertical-align:top;"> <label for="checkbox">This Vacancy is Open</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary btn-sm" ng-disabled="loading" ng-click="submitJobInfo()">
            <i class="fa fa-check"></i> Submit
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- Modal -->
  <div id="qualifications-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <label for="">Qualifications</label>
            <div ng-bind-html="job_details.qualifications"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>

  <!-- Modal -->
  <div id="description-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <label for="">Job Description</label>
            <div ng-bind-html="job_details.job_description"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>

  <div id="compensation-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <label for="">Compensation and Benefit</label>
          <div ng-bind-html="job_details.compensation"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div id="applicants-modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <table class="table table-bordered">
            <tr class="bg-blue">
              <th>Name</th>
              <th>Email</th>
              <th>Contact Number</th>
              <th>Date Applied</th>
              <th>Resume</th>
              <th>Remarks</th>
            </tr>
            <tr ng-repeat="(idx,a) in applicants">
              <td>@{{ a.lastname + ", " + a.firstname + " " + a.middlename }}</td>
              <td>@{{ a.email }}</td>
              <td>@{{ a.contact_no ? a.contact_no : a.primary_mobile }}</td>
              <td>@{{ a.created_at }}</td>
              <td>
                <a href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.id }}" target="_blank">View</a>
              </td>
              <td>
                <a title="@{{ a.remarks }}" class="pointer" ng-click="editRemarks(idx, a)">
                  <span ng-if="a.remarks">@{{ a.remarks.length > 20 ? a.remarks.substring(0, 20) + '...' : a.remarks }}</span>
                  <span ng-if="!a.remarks">+Add Remarks</span>
                </a>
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

  <div id="applicant-remarks-modal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-sm">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ applicant.firstname }} @{{ applicant.lastname }}</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for=""></label>
            <textarea rows="5" class="form-control input-sm" ng-model="applicant.remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer text-right">
            <button class="btn btn-sm btn-primary" ng-click="saveRemarks()">Save Remarks</button>
        </div>
      </div>
    </div>
  </div>

  