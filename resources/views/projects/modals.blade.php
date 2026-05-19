@include('projects/modals/exclusive')
@include('projects/modals/f2f')
@include('projects/modals/featured')
@include('projects/modals/others')
@include('projects/modals/special')
@include('projects/modals/virtual-mega')
@include('projects/modals/virtual-exclusive')

<div id="modalCalendar" class="modal fade" role="dialog">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Date</h4>
			</div>
			<div class="modal-body">
				<div uib-datepicker ng-model="date" class="well well-sm no-margin-bottom" datepicker-options="date_options"></div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-block btn-sm btn-primary" ng-click="setDate(date)">
					<i class="fa fa-check"></i> Set Date
				</button>
			</div>
		</div>
	</div>
</div>

<div id="modalRequestDetails" class="modal fade" role="dialog">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Request Details</h4>
			</div>
			<div class="modal-body">
				<div ng-bind-html="request_details"></div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<div id="modalParticulars" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Particulars</h4>
			</div>
			<div class="modal-body">
				<textarea class="form-control ng-editor"></textarea>
			</div>
			<div class="modal-footer">
				<button class="btn btn-sm btn-default" ng-click="updateParticulars()">Save</button>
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