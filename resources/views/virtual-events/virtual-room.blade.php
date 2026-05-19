@extends('layouts.admin')
@section('content')
<div ng-controller="virtualEventRoomController" onbeforeunload="unload()">
    <section class="content container-fluid relative">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="box-title">@{{ project.event_title }} | @{{ project.event_id_str }}</h1>
                    <div>Project Code : <strong>@{{ project.generated_code }}</strong></div>
                    <div>
                        Company :<strong> @{{ project.company_name }} </strong> | 
                        @{{ project.package_type == 1 ? 'Major Sponsor' : (project.package_type == 2 ? 'Minor Sponsor' : 'Exhibitor') }}
                    </div>
                    <!-- <div>@{{ getTime(project.start_date) | date : 'dd-MMM-yyyy' }} to @{{ getTime(project.end_date) | date : 'dd-MMM-yyyy' }}</div> -->
                </div>
            </div>
        </div>
        <div class="box-body no-padding">
            <div class="row">
                <div class="col-sm-3" id="col-1" style="border-right:1px solid #f4f4f4; overflow:auto;">
                    <div class="padding-10 no-padding-right">
                        <div class="text-sm">
                            <label>APPLICATIONS AND MESSAGES</label> 
                            <a 
                                href="/virtual-events/@{{ project.project_id }}/applicants/export?event_id=@{{ project.event_id_str }}&company=@{{ project.company_name }}" 
                                target="_blank"
                                class="pull-right"><i class="fa fa-download"></i> Export
                            </a>
                        </div>
                        <div class="btn-group mb-10">
                            <button class="btn btn-xs" 
                                ng-class="filter.progress == '' ? 'btn-primary' : 'btn-default'"
                                ng-click="filterApplications('')">All</button>
                            <button class="btn btn-xs btn-default" 
                                ng-class="filter.progress == 'waiting' ? 'btn-primary' : 'btn-default'"
                                ng-click="filterApplications('waiting')">Waiting</button>
                            <button class="btn btn-xs btn-default" 
                                ng-class="filter.progress == 'on-going' ? 'btn-primary' : 'btn-default'"
                                ng-click="filterApplications('on-going')">On-Going</button>
                            <button class="btn btn-xs btn-default" 
                                ng-class="filter.progress == 'done' ? 'btn-primary' : 'btn-default'"
                                ng-click="filterApplications('done')">Done</button>
                            <button class="btn btn-xs" 
                                ng-class="filter.progress == 'untouched' ? 'btn-primary' : 'btn-default'"
                                ng-click="filterApplications('untouched')">Untouched</button>
                        </div>
                        <div class="line"></div>
                        <div class="form-group">
                            <input type="text" class="form-control input-sm" ng-model="search.name" placeholder="Search Applicant" />
                        </div>
                        <ul class="products-list product-list-in-box">
                            <li class="item pointer" ng-repeat="a in applicants | filter:search" ng-click="getDetails(a)">
                                <div class="product-info no-margin">
                                    <a class="product-title text-uppercase" 
                                        ng-class="applicant_details.id == a.id ? 'text-blue' : 'text-gray'">
                                        <i class="fa @{{ a.status == 'Active' ? 'fa-check-circle' : 'fa-circle' }}"  ng-class="online.indexOf(a.applicant_user_id) >= 0 ? 'text-green' : 'text-gray'"></i> &nbsp;
                                        @{{ a.name }}
                                    </a>
                                    <span ng-if="a.is_read == 0 && a.sender == 'applicant'" class="label label-danger pull-right">New</span></a>
                                    <span class="product-description"
                                        ng-class="applicant_details.applicant_user_id == a.applicant_user_id ? 'text-black' : 'text-gray'">
                                        <div ng-bind-html="a.message"></div>
                                    </span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-9" id="col-2">
                    <div class="padding-10 no-padding-left">
                        <table width="100%" class="table table-bordered font-sm">
                            <tr class="bg-gray text-bold">
                                <td></td>
                                <td>
                                    Total Applications : @{{ project.summary.total_applications }}
                                </td>
                                <td>Online : @{{ !online ? 0 : online.length }}</td>
                                <td>Offline : @{{ project.summary.total_applications - online.length }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="bg-gray">
                                    <label for="">Progress</label>
                                </td>
                                <td>
                                    Untouched : @{{ project.summary.progress.untouched }}
                                </td>
                                <td>Waiting : @{{ project.summary.progress.waiting }}</td>
                                <td>On Going : @{{ project.summary.progress.on_going }}</td>
                                <td>Done : @{{ project.summary.progress.done }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td class="bg-gray">
                                    <label for="">Final Status</label>
                                </td>
                                <td>Qualified : @{{ project.summary.final_status.qualified }}</td>
                                <td>Mismatch : @{{ project.summary.final_status.mismatch }}</td>
                                <td>Failed : @{{ project.summary.final_status.failed }}</td>
                                <td>Shortlisted/Near Hire :  @{{ project.summary.final_status.short_listed }}</td>
                                <td>Passed : @{{ project.summary.final_status.passed }}</td>
                                <td>HOTS : @{{ project.summary.final_status.hots }}</td>
                                <td>Hired : @{{ project.summary.final_status.hired }}</td>
                                <td>Withdrawn : @{{ project.summary.final_status.withdrawn }}</td>
                            </tr>
                        </table>
                        <hr />
                        <table width="100%">
                            <tr>
                                <td style="width: 100px;">
                                    <img width="80" src="/template/images/square-logo.png" alt="">
                                    <br>
                                    <br>
                                </td>
                                <td class="vertical-top">
                                    <div>
                                        <h4 style="margin: 0px;">
                                            <a ng-if="!applicant_details.resume" 
                                                href="https://magnusjobfair.com/pdf/applicant-resume/@{{ applicant_details.applicant_id }}" 
                                                target="_blank">
                                                <label class="text-uppercase">@{{ applicant_details.lastname }}, @{{ applicant_details.firstname }} @{{ applicant_details.middlename ? applicant_details.middlename.substring(0, 1) + '.' : '' }}</label> 
                                                <i class="fa fa-download"></i>
                                            </a> 
                                            <a ng-if="applicant_details.resume" 
                                                href="https://magnusjobfair.com/uploads/applicants/resume/@{{ applicant_details.applicant_user_id }}/@{{ applicant_details.resume }}" target="_blank">
                                                <label class="text-uppercase">@{{ applicant_details.lastname }}, @{{ applicant_details.firstname }} @{{ applicant_details.middlename ? applicant_details.middlename.substring(0, 1) + '.' : '' }}</label> 
                                                <i class="fa fa-download"></i>
                                            </a> 
                                            &emsp;
                                            <a ng-if="project.package_type < 3 && applicant_details.faq_id" target="_blank" href="/applicants/pdf/faq/@{{ applicant_details.applicant_id }}" ng-if="applicant_details.app_cm_id">(DOWNLOAD FAQ)</a>
                                        </h4>
                                    </div>
                                    <div><i class="fa fa-phone"></i> @{{ applicant_details.contact_no ? applicant_details.contact_no : 'N/A'}} &emsp; <i class="fa fa-envelope"></i> @{{ applicant_details.email  }}</div>
                                    <div>Education: @{{ applicant_details.highest_educational_level || 'N/A' }}</div>
                                    <div ng-if="!applicant_details.house_no">Address : N/A</div>
                                    <div ng-if="applicant_details.house_no">Address : @{{ applicant_details.house_no }}, @{{ applicant_details.barangay }}, @{{ applicant_details.municipality }}, @{{ applicant_details.province }}</div>
                                </td>
                                <td class="text-right vertical-top">
                                    <button class="btn btn-sm btn-primary" 
                                        ng-click="openChatbox(true)"
                                        ng-if="applicant_details.conversation_id">
                                        <i class="fa fa-comment-o"></i> Chat Applicant
                                    </button>
                                    <button class="btn btn-sm btn-success" 
                                        ng-click="admitApplicant(applicant_details)"
                                        ng-if="!applicant_details.conversation_id">
                                        <i class="fa fa-check"></i> Admit Applicant
                                    </button>
                                </td>
                            </tr>
                        </table>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-3">
                                    <label>Progress</label>
                                    <select  class="form-control input-sm" ng-options="p as p for p in progress" ng-model="applicant_details.progress"></select>
                                </div>
                                <div class="col-sm-3">
                                    <label>Process of Application</label>
                                    <input type="text" class="form-control input-sm" ng-model="applicant_details.application_process">
                                </div>
                                <div class="col-sm-2">
                                    <label>Final Status</label>
                                    <select class="form-control input-sm" 
                                        ng-model="applicant_details.final_status" 
                                        ng-options="s as s for s in final_status"></select>
                                </div>
                                <div class="col-sm-2">
                                    <label>Position</label>
                                    <input type="text" class="form-control input-sm" readonly ng-model="applicant_details.job_title">
                                </div>
                                <div class="col-sm-2">
                                    <label>Date Hired</label>
                                    <input type="date" class="form-control input-sm" ng-model="applicant_details.date_hired">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div><label for="">Position Applying For : </label> @{{ applicant_details.job_title }}</div>
                                    <div><label for="">Have you tried applying with our company before? </label> @{{ applicant_details.applied_before == 1 ? 'YES' : 'NO' }}</div>
                                    <div><label for="">Have you ever work with our company before? </label> @{{ applicant_details.worked_before == 1 ? 'YES' : 'NO' }}</div>
                                </div>
                                <div class="form-group">
                                    <label for="">Links</label>
                                    <div  ng-repeat="l in project.links track by $index">
                                        <a href="l">@{{ l }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div>
                                    <label for="">
                                        <input type="checkbox"> Request to Download/Upload File
                                    </label>
                                </div>
                                <div>
                                    <label for="">
                                        <input type="checkbox"> List of documents for download (max of 3)
                                    </label>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4" ng-repeat="(idx, f) in project.files">
                                        <div class="form-group">
                                            <a target="_blank" href="http://magnus.localhost/uploads/projects/@{{ project.project_id }}/files/@{{ f }}" class="">
                                                <i class="fa fa-file-o"></i> &emsp;File @{{ idx + 1 }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Files Uploaded By Applicant</label>
                                    <div class="row">
                                        <div class="col-sm-4" ng-repeat="(idx, f) in applicant_details.uploaded_files">
                                            <a href="https://magnusjobfair.com/uploads/applicants/virtual-room/@{{ applicant_details.id }}/@{{ f }}">
                                                <i class="fa fa-file-o"></i> &emsp; File @{{ idx + 1 }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                @if(Auth::user()->account_type == 'career-manager')
                                <div class="form-group">
                                    <label for="">Career Manager Remarks</label>
                                    <textarea rows="5" class="form-control input-sm" ng-model="applicant_details.career_manager_remarks" {{ Auth::user()->account_type == 'career-manager' ? '' : 'readonly' }}></textarea>
                                </div>
                                @endif
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Client Remarks</label>
                                    <textarea rows="5" class="form-control input-sm" ng-model="applicant_details.company_remarks" {{ Auth::user()->account_type == 'company' ? '' : 'readonly' }}></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button class="btn btn-sm btn-primary" ng-click="saveApplicationDetails()">
                                <i class="fa fa-check"></i> Save Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="abs-chatbox" ng-if="chatbox_open">
        <div class="box box-primary direct-chat direct-chat-primary no-margin-bottom no-border-top">
            <div class="box-header with-border bg-blue">
                <h3 class="box-title">@{{ applicant_details.firstname }} @{{ applicant_details.lastname }}</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" ng-click="openChatbox(false)">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="direct-chat-messages">
                    <div id="chat-cont">
                        <div class="direct-chat-msg" 
                            ng-repeat="m in messages | orderBy:'-'" 
                            ng-class="m.sender == 'applicant' ? '' : 'right'">
                            <div class="direct-chat-info clearfix">
                                <span class="direct-chat-name"
                                    ng-class="m.sender == 'applicant' ? 'pull-left' : 'pull-right'">@{{ m.sender == 'applicant' ? m.applicant_name : m.recruiter_name }}</span>
                                <span class="direct-chat-timestamp"
                                    ng-class="m.sender == 'applicant' ? 'pull-right' : 'pull-left'">@{{ m.date_sent | date:'dd-MMM-yyyy hh:mm a' }}</span>
                            </div>
                            <img class="direct-chat-img img-bordered-sm" src="@{{ m.sender == 'applicant' ? '/template/images/noimage.jpg' : '/template/images/square-logo.png' }}" alt="message user image">
                            <div class="direct-chat-text">
                                <div style="white-space:pre-wrap;" ng-bind-html="m.message"></div>
                            </div>
                        </div>
                        <div id="focus"></div>
                    </div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <div class="input-group">
                        <textarea type="text" ng-model="message" placeholder="Type Message ..." class="form-control"></textarea>
                        <span class="input-group-btn">
                            <button style="height:54px;" type="button" class="btn btn-primary btn-flat" ng-disabled="sending_message" ng-click="sendMessage(message)">
                                <i class="fa fa-send"></i> Send
                            </button>
                        </span>
                    </div>
                </div>
            <!-- /.box-footer-->
            </div>
        </div>
    </section>

</div>
<script>
    $(document).ready(function() {
        var doc_height = $(document).height();
        var col2 = $('#col-2').height();
        if(doc_height > col2) {
            $('#col-1').css({"height" : doc_height - 218.6 + "px"});
        }
        else {
            $('#col-1').css({"height" : col2 + "px"});
        }
    });
</script>
@endsection