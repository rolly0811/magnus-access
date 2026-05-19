@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Featured Company Info
  </h1>
  <ol class="breadcrumb">
    <li><a href="/"><i class="fa fa-home"></i> Dashboard</a></li>
    <li>
        <a class="active">Featured Company Info</a>
    </li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="featuredController">
	<div class="box box-primary">
    <div class="box-header with-border">
      Create Project Request
    </div>
    <div class="box-body">
      <div class="form-group">
        <table>
          <tr>
            <td style="width:100px;">
              <img src="uploads/companies/@{{ details.company.id }}/@{{ details.company.logo }}" alt="" width="100" class="mr-15">
            </td>
            <td class="vertical-top">
              <div class="form-group-sm">
                <label for="">Company Name: </label> @{{ details.company.company_name }}
              </div>
              <div class="form-group-sm">
                <label for="">Office Address: </label> @{{ details.company.office_address }}
              </div>
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <br>
              <div class="form-group">
                <label for="">Company Profile</label>
                <div ng-bind-html="details.company.company_profile"></div>
              </div>
            </td>
          </tr>
        </table>
      </div>
      
      <div class="row">
        <div class="col-sm-6">
          <div class="btn-group">
            <button ng-click="loadDetailsByStatus('active')" class="btn btn-sm" ng-class="status=='active' ? 'btn-primary' : 'btn-default'">
              Active
            </button>
            <button ng-click="loadDetailsByStatus('expired')" class="btn btn-sm" ng-class="status=='expired' ? 'btn-primary' : 'btn-default'">
              Expired
            </button>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group-sm text-right">
            <button class="btn btn-sm btn-default" 
              ng-click="addRecord()" 
              ng-disabled="job_vacancies.length >= (subscription.allowed_titles + subscription.additional_title)">
              <i class="fa fa-plus"></i> Add Record
            </button>
          </div>
        </div>
      </div>
      <table class="table table-bordered">
        <thead>
          <tr class="bg-blue">
            <th>Job Title</th>
            <th>No. of Vacancies</th>
            <th>Job Description</th>
            <th>Qualifications</th>
            <th>Compensations</th>
            <th style="width : 180px;">Subscription Period</th>
            <th>Applicants</th>
            <th style="width: 100px; text-align: center;">Status</th>
            <th style="width: 100px; text-align: center;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr ng-if="job_vacancies.length == 0">
            <td colspan="9">
              No Records Found.
            </td>
          </tr>
          <tr ng-repeat="j in job_vacancies">
            <td>@{{ j.job_title }}</td>
            <td>@{{ j.job_vacancies }}</td>
            <td><a class="btn btn-default btn-xs" ng-click="viewDescription(j);">View Description</a></td>
            <td><a class="btn btn-default btn-xs" ng-click="viewQualifications(j);">View Qualifications</a></td>
            <td>
              <a class="btn btn-default btn-xs" ng-click="viewCompensation(j);" ng-if="j.compensation">View Compensation</a>
            </td>
            <td class="text-center">
              @{{ convertToDate(j.subscription_start) | date:'MM/dd/yyyy' }} - @{{ convertToDate(j.subscription_end) | date:'MM/dd/yyyy' }}
            </td>
            <td class="text-center">
              @{{ j.applicants }}
            </td>
            <td class="text-center">
              <button class="btn btn-xs btn-block" ng-class="j.status == 1 ? 'btn-success' : 'btn-danger'">
                <i class="fa" ng-class="j.status == 1 ? 'fa-check' : 'fa-close'"></i> @{{ j.status == 1 ? 'Open' : 'Closed' }}
              </button>
            </td>
            <td class="text-center">
              <button class="btn btn-xs btn-warning" ng-click="editRecord(j)">
                <i class="fa fa-edit"></i>
              </button>
              <button class="btn btn-xs btn-danger" ng-click="deleteRecord(j)">
                <i class="fa fa-close"></i>
              </button>
            </td>
          </tr>
          <tr ng-if="details.job_vacancies.length == 0">
            <td colspan="5">No Records Found.</td>
          </tr>
        </tbody>
      </table>

    </div>
  </div>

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
            <div class="col-sm-6">
              <div class="form-group">
                <label for="">Project Code</label>
                <select class="form-control input-sm" 
                  ng-options="p as p.generated_code for p in projects" 
                  ng-model="project"></select>
                <input type="hidden" ng-model="project.id">
              </div>
            </div>
            <div class="col-sm-3" ng-if="project.id">
              <div class="form-group">
                <label for="">Subscription Start</label>
                <div class="form-control input-sm">@{{ convertToDate(project.subscription_start) | date: 'dd-MMM-yyyy' }}</div>
              </div>
            </div>
            <div class="col-sm-3" ng-if="project.id">
              <div class="form-group">
                <label for="">Subscription End</label>
                <div class="form-control input-sm">@{{ convertToDate(project.subscription_end) | date: 'dd-MMM-yyyy' }}</div>
              </div>
            </div>
          </div>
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
            <textarea rows="10" class="form-control input-sm" id="editor1"></textarea>
          </div>
          <div class="form-group">
            <label for="">Qualifications</label>
            <textarea rows="10" class="form-control input-sm" id="editor2"></textarea>
          </div>
          <div class="form-group">
            <label for="">Compensation and Benefit</label>
            <textarea rows="10" class="form-control input-sm" id="editor3"></textarea>
          </div>
          <div class="form-group">
            <input type="checkbox" ng-model="vacancy.status" ng-true-value="1" ng-false-value="0" id="checkbox" style="vertical-align:top;"> <label for="checkbox">This Vacancy is Open</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary btn-sm" ng-click="submitJobInfo()">
            <i class="fa fa-check"></i> Submit
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- Request Details -->
  <div id="qualifications-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Qualifications</label>
          </div>
          <div ng-bind-html="job_details.qualifications"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>

  <!-- Request Details -->
  <div id="description-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Job Description</label>
          </div>
          <div ng-bind-html="job_details.job_description"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>

  <!-- Request Details -->
  <div id="compensation-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ job_details.job_title }}</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Compensation and Benefits</label>
          </div>
          <div ng-bind-html="job_details.compensation"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection