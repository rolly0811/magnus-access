<!-- Code 1: Modal for F2F Mega Job Fair-->
<div id="modalCode6" class="modal fade" role="dialog"> 
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Code Generator | @{{ project_info.company_name }}</h4>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="">Project Category</label>
					<input type="text" readonly class="form-control input-sm" ng-model="project_info.category">
				</div>
				<div class="form-group">
					<label for="">Event ID</label>
					<select 
                        ng-options="e.id as e.event_id for e in virtual_events" 
                        ng-model="project_info.event_id" 
                        class="form-control input-sm"></select>
				</div>
				<div class="form-group">
					<label for="">Event Title</label>
					<input type="text" 
                        class="form-control input-sm" 
                        ng-model="virtual_event_details[project_info.event_id].event_title" readonly>
				</div>
				<div class="form-group">
					<label for="">Start Date</label>
					<input type="text" class="form-control input-sm" 
                        ng-model="virtual_event_details[project_info.event_id].start_date" readonly>
				</div>
                <div class="form-group">
					<label for="">End Date</label>
					<input type="text" class="form-control input-sm" 
                        ng-model="virtual_event_details[project_info.event_id].end_date" readonly>
				</div>
                <div class="form-group">
					<label for="">Package Type</label>
					<select class="form-control input-sm" ng-options="t.id as t.name for t in package_types" ng-model="project_info.package_type"></select>
				</div>
				<div class="form-group">
					<label for="cb1">
						<input id="cb1" type="checkbox" ng-model="project_info.allow_edit" ng-true-value="1" ng-false-value="0"/>
						Activate Client - Edit Job Posting
					</label>
				</div>

				<div class="row">
					<div class="form-group">
						<div style="height:4px;" class="bg-blue"></div>
					</div>
				</div>
				<div class="form-group">
					<label for="particulars">
						<a class="pointer" ng-click="viewParticulars(project_info.particulars)">
							<i class="fa fa-edit"></i> View Particulars
						</a>
					</label>
				</div>
				<div class="form-group">
					<label for="particulars">
						Subtotal
					</label>
					<!-- <input type="text" class="form-control input-sm" ng-model="project_info.subtotal"> -->
					<div class="form-control input-sm" readonly>@{{ project_info.subtotal | number:2 }}</div>
				</div>
				<div class="form-group">
					<label for="particulars">
						Tax
					</label>
					<!-- <input type="text" class="form-control input-sm" ng-model="project_info.tax"> -->
					<div class="form-control input-sm" readonly>@{{ project_info.tax | number:2 }}</div>
				</div>
				<div class="form-group">
					<label for="particulars">
						Total
					</label>
					<!-- <input type="text" class="form-control input-sm" ng-model="project_info.total"> -->
					<div class="form-control input-sm" readonly>@{{ project_info.total | number:2 }}</div>
				</div>

				<div class="row">
					<div class="form-group">
						<div style="height:4px;" class="bg-blue"></div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-3">Handler</label>
						<div class="col-sm-9">
							<input type="text" class="form-control input-sm" ng-value="project_info.handler_name" readonly>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-3">Quotation Number</label>
						<div class="col-sm-9">
							<input type="text" class="form-control input-sm" readonly ng-model="project_info.quotation_number" />
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-sm-3">Quotation Status</label>
						<div class="col-sm-9">
							<input type="text" class="form-control input-sm" readonly ng-model="status.quotation[project_info.quotation_status].status" />
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-sm-3">Bill To</label>
						<div class="col-sm-9">
							<!-- <input type="text" class="form-control input-sm" ng-model="project_info.bill_to" /> -->
							<select class="form-control input-sm" 
								ng-model="project_info.bill_to" 
								ng-options="b.id as b.contact_person for b in billers">
							</select>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-sm-3">Generated Code</label>
						<div class="col-sm-9">
							<input type="text" class="form-control input-sm" readonly ng-model="project_info.generated_code"/>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" ng-click="submitCode()" ng-disabled="loading">
					<i class="fa" ng-class="loading ? 'fa-spinner fa-spin' : 'fa-check'"></i> Submit
				</button>
			</div>
		</div>
	</div>
</div>