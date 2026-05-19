<!-- F2F Mega Job Fair -->
<div id="f2f-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">F2F Mega Job Fair</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
            <label for="">Requested By</label>
            <div class="row">
                <div class="col-sm-6">
                    <input readonly type="text" class="form-control input-sm" value="{{ Auth::user()->name }}"/>
                </div>
                <div class="col-sm-6">
                    <input readonly type="text" class="form-control input-sm" value="{{ date('M d, Y') }}"/>
                </div>
            </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Event Title</label>
              <select class="form-control input-sm" 
                ng-model="request.eid" 
                ng-options="e.id as e.title for e in events"
                ng-change="selectEvent(request.eid)">
              </select>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Event ID</label>
              <input type="text" readonly ng-model="request.event_id" class="form-control input-sm">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Date(s)</label>
              <div class="input-group">
                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                <input type="text" ng-model="request.dates" class="form-control input-sm" readonly>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="">From</label>
                  <input type="text" readonly class="form-control input-sm" ng-model="request.time_from">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="">Until</label>
                  <input type="text" readonly class="form-control input-sm" ng-model="request.time_to">
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- <div class="form-group">
            <label for="">Event Date</label>
            <div class="input-group">
                <input readonly type="text" class="form-control input-sm" ng-model="request.event_date" uib-datepicker-popup="MM/dd/yyyy" is-open="eventDP.opened" datepicker-options="dateOptions"/>
                <div class="input-group-btn">
                    <button class="btn btn-sm btn-default" ng-click="eventDP.opened = true;"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
        </div> -->
        <div class="form-group">
            <label for="">Venue</label>
            <textarea rows="5" class="form-control input-sm" ng-model="request.venue"></textarea>
        </div>
      </div>
      <div class="modal-footer text-right">
        <button class="btn btn-primary btn-sm" ng-click="submitRequest()">
            <i class="fa fa-check"></i>
            Submit
        </button>
      </div>
    </div>

  </div>
</div>

<!-- Exclusive Events -->
<div id="exclusive-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Exclusive Events</h4>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label>Target Date</label>
                    <input type="date" class="form-control input-sm" onkeydown="return false;" ng-model="request.event_date">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" class="form-control input-sm" onkeydown="return false;" ng-model="request.end_date">
                </div>
            </div>
        </div>
        <div class="form-group-sm text-right">
          <button class="btn btn-sm btn-default" ng-click="addJobVacancy()"><i class="fa fa-plus"></i> Add Job Vacancy</button>
        </div>
        <article ng-repeat="(idx, j) in request.job_vacancies">
          <div class="row">
            <div class="col-sm-9">
              <div class="form-group">
                <label for="">Job Title</label> (<a class="pointer text-red text-sm" ng-click="removeVacancy(idx)"> <u>Remove</u></a>)
                <input type="text" class="form-control input-sm" ng-model="j.job_title"/>
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label for="">Vacancies</label>
                <input type="number" class="form-control input-sm" ng-model="j.job_vacancies" style="resize:none;"/>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="">Qualifications</label>
            <textarea class="form-control input-sm" ng-model="j.qualifications"></textarea>
          </div>
          <hr>
        </article>

        <div class="form-group">
          <label for="">Explain the hiring process you want to include during the virtual event and your preferred Location/City/Venue</label>
          <textarea rows="5" class="form-control input-sm" ng-model="request.prefered_hiring_process"></textarea>
        </div>

      </div>
      <div class="modal-footer text-right">
        <button class="btn btn-sm btn-primary" ng-click="submitRequest()">
          <i class="fa fa-check"></i> 
          Submit
        </button>
      </div>
    </div>

  </div>
</div>

<!-- Special Events -->
<div id="special-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Special Event</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="">Brief Description of your SPECIAL EVENT</label>
          <textarea rows="10" class="form-control input-sm" placeholder="Enter the details of your request." ng-model="request.special_event_description"></textarea>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-sm btn-primary" ng-click="submitRequest()"><i class="fa fa-check"></i> Submit</button>
      </div>
    </div>

  </div>
</div>

<!-- Other Events -->
<div id="other-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Others</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label for="">Brief Description of your Request</label>
          <textarea rows="10" class="form-control input-sm" ng-model="request.request_description" placeholder="Enter the details of your request."></textarea>
        </div>
        <div class="form-group">
          <label for="">Date of Completion</label>
          <div class="input-group">
            <input type="text" readonly class="form-control input-sm" ng-model="request.completion_date"  uib-datepicker-popup="MM/dd/yyyy" is-open="eventDP.opened" datepicker-options="dateOptions">
            <div class="input-group-btn">
                <button class="btn btn-sm btn-default" ng-click="eventDP.opened = true;"><i class="fa fa-calendar"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-sm btn-primary" ng-click="submitRequest()"><i class="fa fa-check"></i> Submit</button>
      </div>
    </div>

  </div>
</div>

<!-- Featured Events Modal -->
<div id="featured-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Featured</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Minimum Job Title</label>
              <input type="text" class="form-control input-sm" ng-model="request.minimum_job_title" readonly/>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Additional Title</label>
              <input type="text" class="form-control input-sm" ng-model="request.additional_title">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Estimated Start Date of Activation</label>
              <!-- <div class="input-group">
                <input type="text" readonly class="form-control input-sm" 
                  ng-model="date" 
                  uib-datepicker-popup="MM/dd/yyyy" 
                  is-open="eventDP.opened" datepicker-options="dateOptions" ng-change="setDate('estimated_activation_date', date)">
                <div class="input-group-btn">
                  <button class="btn btn-sm btn-default" ng-click="eventDP.opened = true;"><i class="fa fa-calendar"></i></button>
                </div>
              </div> -->
              <input type="date" class="form-control input-sm" ng-model="request.estimated_activation_date">
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Duration (Days)</label>
              <input type="text" class="form-control input-sm" ng-model="request.duration">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm" ng-click="submitRequest()">
          <i class="fa fa-check"></i> Submit
        </button>
      </div>
    </div>

  </div>
</div>

<!-- Virtual Mega Event Details -->
<div id="v-mega-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Virtual Events (MEGA)</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Event ID</label>
              <select class="form-control input-sm"
                ng-model="request.event_id" 
                ng-options="v.id as v.event_id for v in virtual_events"
                ng-click="selectVirtualEvent(request.event_id)">
              </select>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="">Event Title</label>
              <input type="text" ng-model="request.event_title" class="form-control input-sm" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-4">
            <div class="form-group">
              <label for="">Start Date</label>
              <div class="form-control input-sm" readonly>
                @{{ request.start_date | date:'dd-MMM-yyyy' }}
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="">End Date</label>
              <div class="form-control input-sm" readonly>
                @{{ request.end_date | date:'dd-MMM-yyyy' }}
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="">Duration (Days)</label>
              <div class="form-control input-sm" readonly>
                @{{ request.duration }}
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label for="">Preferred Package</label>
          <select class="form-control input-sm" ng-model="request.package_type" ng-options="p.id as p.type for p in package_types"></select>
        </div>
        <div class="form-group">
          <div>
            <i>
              Packages will be discussed with you by your Handler. 
            </i>
          </div>
          <div>
            <i>
              Your Handler will send a separate Quotation to confirm your final package.
            </i>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary btn-sm" ng-click="submitRequest()" ng-disabled="!request.event_id">
          <i class="fa fa-check"></i> Submit
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Virtual Exclusive Event Details -->
<div id="v-exclusive-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Hiring Employers</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-6">
              <div class="form-group">
                  <label>Start Date</label>
                  <input type="date" class="form-control" ng-model="request.start_date">
              </div>
          </div>
          <div class="col-sm-6">
              <div class="form-group">
                  <label>End Date</label>
                  <input type="date" class="form-control" ng-model="request.end_date">
              </div>
          </div>
        </div>
        <hr>
        <div class="form-group">
          <label for="">Explain the hiring process you'd like to happen during the event. Include the compensation and benefit, other packages, promo for the applicants. And the duration of the process, will it be one day hiring process or it will take several days.</label>
          <textarea rows="5" class="form-control input-sm" ng-model="request.prefered_hiring_process_during_virtual_event"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" ng-click="submitRequest()" class="btn btn-primary"><i class="fa fa-check"></i> Submit</button>
      </div>
    </div>

  </div>
</div>

<!-- Request Details -->
<div id="details-modal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">@{{ details.category }}</h4>
      </div>
      <div class="modal-body">
        <div ng-bind-html="details.request_details"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>


<div id="modalQuotation" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Signed Quotation</h4>
			</div>
			<div class="modal-body">
				<div class="form-group">
          <label for="">Choose File (.pdf)</label>
					<div class="input-group">
						<input type="text" class="form-control input-sm" readonly ng-model="quotation.filename"/>
						<div class="input-group-btn">
              <button class="btn btn-sm btn-default" ng-click="chooseFile()">
                <i class="fa fa-upload"></i>
              </button>
              <input style="display:none;" type="file" 
                accept="application/pdf"
                id="quotation-file" 
                file-model="quotation.file">
            </div>
					</div>
				</div>
        <div class="form-group">
          <iframe id="i-preview" width="100%" height="800" ng-show="quotation.file || quotation.signed_quotation">
          
          </iframe>
        </div>
			</div>
			<div class="modal-footer text-right">
				<button class="btn btn-primary" ng-click="submitSignedQuotation()" ng-disabled="!quotation.file">
          <i class="fa fa-check"></i> Submit
        </button>
			</div>
		</div>
	</div>
</div>
