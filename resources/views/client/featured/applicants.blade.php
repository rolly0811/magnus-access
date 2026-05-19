@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Featured Company
  </h1>
  <ol class="breadcrumb">
    <li><a href="/"><i class="fa fa-home"></i> Dashboard</a></li>
    <li>
        <a class="active">Featured Company</a>
    </li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="featuredApplicantsController">
	<div class="box box-primary">
    <div class="box-header with-border">
      <h1 class="box-title">Applicants</h1>
    </div>
    <div class="box-body">
      <table class="table table-bordered">
        <tr class="bg-blue">
          <th>Job Title</th>
          <th>Applicant</th>
          <th>Project Code</th>
          <th>Application Date</th>
          <th>Resume</th>
          <th>Remarks</th>
        </tr>
        <tr ng-repeat="(idx, a) in applicants">
          <td>@{{ a.job_title }}</td>
          <td>@{{ a.firstname }} @{{ a.lastname }}</td>
          <td>@{{ a.generated_code }}</td>
          <td>@{{ converToDate(a.created_at) | date:'dd-MMM-yyyy hh:mm a' }}</td>
          <td style="width:80px;" >
            <a target="_blank" href="https://magnusjobfair.com/pdf/applicant-resume/@{{ a.applicant_id }}" class="btn btn-block btn-xs btn-danger">
              <i class="fa fa-file-pdf-o"></i> View
            </a>
          </td>
          <td>
            <a class="pointer" title="@{{ a.remarks }}" ng-click="viewRemarks(idx, a)">
              <span ng-if="a.remarks">@{{ a.remarks.length > 20 ? a.remarks.substring(0, 20) + '...' : a.remarks }}</span>
              <span ng-if="!a.remarks">+Add Remarks</span>
            </a>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <div id="modal-applicant-details" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-blue">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">@{{ applicant.firstname }} @{{ applicant.lastname }}</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="">Remarks</label>
            <textarea ng-model="applicant.remarks" class="form-control input-sm"></textarea>
          </div>
        </div>
        <div class="modal-footer text-right">
          <button class="btn btn-sm btn-primary" ng-click="saveRemarks()">
            Save Remarks
          </button>
        </div>
      </div>

    </div>
  </div>
</section>

@endsection