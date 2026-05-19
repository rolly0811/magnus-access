@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="faqCtrl">
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="row">
                        <div class="col-sm-8">
                            <h1 class="box-title">FAQ Form</h1>
                        </div>
                        <div class="col-sm-4 text-right">
                            <a href="/cm/faq/additional-questions" target="_blank" class="btn btn-default btn-sm">
                                <i class="fa fa-gear"></i> Additional Question Settings
                            </a>

                            <a href="/applicants/pdf/faq/@{{ applicant.applicant_id }}" target="_blank" class="btn btn-sm btn-danger">
                                <i class="fa fa-file-pdf-o"></i> PDF View
                            </a>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr class="bg-gray">
                            <td colspan="4">
                                <label for="">APPLICANT DETAILS</label>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:25%;">
                                <label for="">Full Name</label>
                                <div class="form-control input-sm" readonly>
                                    @{{ applicant.firstname }} @{{ applicant.lastname }}
                                </div>
                            </td>
                            <td style="width:25%;">
                                <label for="">Birthdate</label>
                                <input type="date" class="form-control input-sm" ng-model="applicant.birthdate">
                            </td>
                            <td style="width:25%;">
                                <label for="">Age</label>
                                <div class="form-control input-sm" readonly>
                                    @{{ getBirthdate(applicant.birthdate) }}
                                </div>
                            </td>
                            <td style="width:25%;">
                                <label for="">Current Employment Status</label>
                                <select name="employment_status" class="form-control input-sm" 
                                    ng-model="applicant.employment_status"
                                    ng-options="e as e for e in employment_types"></select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="">Primary Email</label>
                                <input type="email" class="form-control input-sm" ng-model="applicant.email" readonly />
                            </td>
                            <td colspan="2">
                                <label for="">Secondary Email</label>
                                <input type="email" class="form-control input-sm" ng-model="applicant.secondary_email" />
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="">Primary Mobile</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.contact_no" readonly />
                            </td>
                            <td colspan="2">
                                <label for="">Secondary Mobile</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.secondary_mobile">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="">Home Address*</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.home_address" />
                            </td>
                            <td>
                                <label for="">ZIP Code*</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.zip_code" />
                            </td>
                            <td>
                                <label for="">City*</label>
                                <select class="form-control input-sm" ng-model="applicant.city" ng-options="c.city_name as c.city_name for c in cities">
                            </td>
                        </tr>
                        <tr class="bg-gray">
                            <td colspan="4">
                                <label for="">EDUCATIONAL BACKGROUND</label>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="">School</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.school" />
                            </td>
                            <td>
                                <label for="">Course</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.course" />
                            </td>
                            <td>
                                <label for="">School Year</label>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control input-sm" placeholder="Start (eg. 2001)" ng-model="applicant.sy_start" />
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control input-sm"  placeholder="End (eg. 2005)" ng-model="applicant.sy_end" />
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div><label for="" class="vertical-top">TOR/Diploma/Cert</label></div>
                                <label for="" class="vertical-top">YES</label> &nbsp;<input type="checkbox" ng-model="applicant.diploma" ng-true-value="1" ng-false-value="0"/>
                            </td>
                            <td colspan="3">
                                <div><label for="">Govt. IDs on Hand</label></div>
                                <table style="width:100%;">
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                ng-model="govt_ids[1]"
                                                ng-true-value="1"
                                                ng-false-value="0"/> <label for="" class="vertical-top">SSS</label>
                                        </td>
                                        <td>
                                            <input type="checkbox"
                                                ng-model="govt_ids[2]"
                                                ng-true-value="1"
                                                ng-false-value="0"/> <label for="" class="vertical-top">TIN</label>
                                        </td>
                                        <td>
                                            <input type="checkbox"
                                                ng-model="govt_ids[3]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Driver's License</label>
                                        </td>
                                        <td>
                                            <input type="checkbox"
                                                ng-model="govt_ids[4]"
                                                ng-true-value="1"
                                                ng-false-value="0"/> <label for="" class="vertical-top">PRC</label>
                                        </td>
                                        <td>
                                            <input type="checkbox"
                                                ng-model="govt_ids[5]"
                                                ng-true-value="1"
                                                ng-false-value="0"/> <label for="" class="vertical-top">Philhealth</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[6]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Voter's ID</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[7]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">NBI Clearance</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[8]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">NBI ID</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[9]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">UMID</label> 
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[10]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">OWWA E-Card</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[11]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">GSIS Card</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[12]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Senior Citizen ID</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[13]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">PWD ID</label> 
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[14]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Philippine Postal ID</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[15]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Passport</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[16]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">Pag-Ibig</label>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                ng-model="govt_ids[17]"
                                                ng-true-value="1"
                                                ng-false-value="0" /> <label for="" class="vertical-top">National ID</label>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <label for="">Highest Educational Attainment</label>
                                <select class="form-control input-sm"
                                    ng-model="applicant.educational_attainment"
                                    ng-options="a as a for a in attainments"></select>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </table>

                    <table class="table table-bordered no-border-top">
                        <tr class="bg-gray">
                            <th colspan="7">Work Experience <a class="pointer" ng-click="addExperience()">(+ADD)</a></th>
                        </tr>
                        <tr>
                            <th>Industry</th>
                            <th>Company</th>
                            <th>Site</th>
                            <th>Position</th>
                            <th>Start/End</th>
                            <th>Monthly Salary</th>
                            <th>Del</th>
                        </tr>
                        <tr ng-repeat="(idx, e) in experiences">
                            <td>
                                <!-- <select class="form-control input-sm" 
                                    ng-model="e.industry"
                                    ng-options="i as i for i in industries"></select> -->
                                <input list="industry_@{{ e.id }}" ng-model="e.industry">
                                <datalist id="industry_@{{e.id}}">
                                    <option ng-repeat="i in industries" value="@{{ i }}">
                                </datalist>
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" ng-model="e.company">
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" ng-model="e.site">
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" ng-model="e.position">
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <input type="month" class="form-control input-sm" ng-model="e.start_date">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="month" class="form-control input-sm" ng-model="e.end_date">
                                        <div><input type="checkbox" /> Present</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control input-sm" ng-model="e.salary">
                            </td>
                            <td>
                                <button class="btn btn-sm btn-danger" ng-click="removeExperience(idx, e)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="experiences.length == 0">
                            <td colspan="7">No Records Found.</td>
                        </tr>
                    </table>

                    <table class="table table-bordered">
                        <tr>
                            <td style="width: 50%;">
                                <label for="">Expected Monthly Salary</label>
                                <div class="input-group">
                                    <input type="text" class="form-control input-sm" ng-model="applicant.expected_salary">
                                    <div class="input-group-addon">
                                        <input type="checkbox" 
                                            ng-model="applicant.expected_salary_negotiable"
                                            ng-true-value="1" 
                                            ng-false-value="0"/> 
                                        <strong>Negotiable</strong>
                                    </div>
                                </div>
                            </td>
                            <td style="width: 50%;">
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.can_work_onsite"
                                    ng-true-value="1" 
                                    ng-false-value="0"/> 
                                <label class="vertical-top" for="" >Amenability to work onsite ASAP</label>
                            </td>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.work_from_home"
                                    ng-true-value="1"
                                    ng-false-value="0" /> <label class="vertical-top">Work from Home</label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <label for="">Preferred Work Shift</label>
                                <select class="form-control input-sm" 
                                    ng-model="applicant.preferred_shift"
                                    ng-options="s as s for s in shifts"></select>
                            </td>
                            <td>
                                <label for="">Availability for Employment</label>
                                <input type="text" class="form-control input-sm" ng-model="applicant.employment_availability"/> 
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.travel"
                                    ng-true-value="1"
                                    ng-false-value="0"/> 
                                <label class="vertical-top" for="">
                                    Willing to travel for Business
                                </label>
                            </td>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.field_work"
                                    ng-true-value="1"
                                    ng-false-value="0"/> 
                                <label class="vertical-top" for="">
                                    Willing to do Field Work
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox"  
                                    ng-model="applicant.relocate"
                                    ng-true-value="1"
                                    ng-false-value="0"/> <label class="vertical-top" for="">Willing to Relocate</label>
                            </td>
                            <td>
                            </td>
                        </tr>
                        <!-- <tr>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.prev_employee"
                                    ng-true-value="1"
                                    ng-false-value="0" /> <label class="vertical-top" for="">Previous Employee</label>
                                <div class="row" ng-if="applicant.prev_employee == 1">
                                    <div class="col-sm-6">
                                        <input type="date" class="form-control input-sm" 
                                            ng-model="applicant.prev_employee_date">
                                        <small class="text-blue">Date</small>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control input-sm"
                                            ng-model="applicant.prev_employee_position">
                                        <small class="text-blue">Position</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <input type="checkbox" 
                                    ng-model="applicant.prev_application"
                                    ng-true-value="1"
                                    ng-false-value="0" /> <label class="vertical-top">Previous Applications</label>
                                <div class="row" ng-if="applicant.prev_application == 1">
                                    <div class="col-sm-6">
                                        <input type="date" class="form-control input-sm" 
                                            ng-model="applicant.prev_application_date" />
                                        <small class="text-blue">Date</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                            </td>
                        </tr> -->
                        <tr>
                            <td>
                                
                            </td>
                            <td>
                            </td>
                        </tr>
                    </table>

                    <table class="table table-bordered mt-10">
                        <tr class="bg-gray">
                            <th colspan="2">Additional Questions</th>
                        </tr>
                        <tr ng-repeat="(idx, a) in questions">
                            <td>
                                <div style="white-space: pre-wrap;" ng-bind-html="a.question"></div>
                            </td>
                            <td style="width: 60%;">
                                <div ng-if="a.answer_type == 'textbox'">
                                    <textarea ng-model="a.answer" class="form-control input-sm" ></textarea>
                                </div>
                                <div ng-if="a.answer_type == 'checkbox'">
                                    <input type="checkbox" ng-model="a.answer" ng-true-value="1" ng-false-value="0" />
                                </div>
                                <div ng-if="a.answer_type == 'dropdown'">
                                    <select class="form-control input-sm" 
                                        ng-options="o as o for o in a.answer_options.split(',')"
                                        ng-model="a.answer"></select>
                                </div>
                            </td>
                        </tr>
                        <tr ng-if="questions.length == 0">
                            <td colspan="2">No Records Found.</td>
                        </tr>
                    </table>
                </div>
                <div class="box-footer text-right">
                    <button class="btn btn-sm btn-primary" ng-click="saveFAQ()">
                        <i class="fa fa-check"></i> Save FAQ Form
                    </button>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <h1 class="box-title">Application Process Records (Visible to Client and Applicant)</h1>
                </div>
                <div class="box-body">
                    <div class="form-group text-right">
                        <button class="btn btn-sm btn-primary" ng-click="addApplication()">
                            <i class="fa fa-plus"></i> Add Application
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" style="min-width: 1500px;">
                            <tr class="bg-blue">
                                <th>Date</th>
                                <th>Career Manager</th>
                                <th>Event ID</th>
                                <th>Company</th>
                                <th>Job Vacancy</th>
                                <th>CM Endorsement</th>
                                <th>Admitted At</th>
                                <th>Recruiter</th>
                                <th>Progress</th>
                                <th>Final Status</th>
                                <th>Date Hired</th>
                            </tr>
                            <tr ng-repeat="a in applications">
                                <td>@{{ a.created_at }}</td>
                                <td>@{{ a.career_manager }}</td>
                                <td>@{{ a.event_id_str }}</td>
                                <td>@{{ a.company_name }}</td>
                                <td>@{{ a.job_title }}</td>
                                <td>@{{ a.cm_endorsement }}</td>
                                <td>@{{ a.admitted_at }}</td>
                                <td>@{{ a.admitted_by }}</td>
                                <td>@{{ a.progress }}</td>
                                <td>@{{ a.final_status }}</td>
                                <td>@{{ a.date_hired }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="box-title">Career Manager Transaction Record</h1>
                        </div>
                        <div class="col-sm-6 text-right">
                            <button class="btn btn-sm btn-default" ng-click="addTransaction()">
                                <i class="fa fa-plus"></i> New Transaction Record
                            </button>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <table class="table table-bordered">
                        <tr class="bg-gray">
                            <th>Date</th>
                            <th>Career Manager</th>
                            <th>With CC</th>
                            <th>Call Status</th>
                            <th>Other Industry</th>
                            <th>Del</th>
                        </tr>
                        <tr ng-repeat="(idx, t) in transactions">
                            <td>@{{ t.created_at }}</td>
                            <td>@{{ t.career_manager }}</td>
                            <td>@{{ t.with_cc == 1 ? 'YES' : 'NO' }}</td>
                            <td>@{{ t.call_status }}</td>
                            <td>@{{ t.other_industry }}</td>
                            <td>
                                <button class="btn btn-xs btn-danger" ng-click="deleteTransaction(idx, t)">
                                    <i class="fa fa-close"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="transactions.length == 0">
                            <td colspan="11">No Records Found.</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('career-manager.applicant.modals')
</section>
@endsection