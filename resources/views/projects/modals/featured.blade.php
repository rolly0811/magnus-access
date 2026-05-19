<div id="modalCode8" class="modal fade" role="dialog">
	<div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Code Generator | @{{ project_info.company_name }}</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Product Category:</label>
						<div class="col-sm-7">
							<div class="form-control input-sm" readonly>@{{ project_info.category }}</div>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Number of Job Title Allowed:</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="project_info.allowed_titles" readonly>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Additional Title:</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="project_info.additional_title">
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Subscription Period:</label>
						<div class="col-sm-7">
							<div class="row">
								<div class="col-sm-6">
									<div class="input-group">
										<input type="date" class="form-control input-sm" 
											ng-model="project_info.subscription_start" 
											ng-change="changeSubscriptionEnd(project_info.subscription_start, project_info.subscription_duration)">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="input-group">
										<input type="date" class="form-control input-sm" readonly ng-model="project_info.subscription_end">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Subscription Duration (days):</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="project_info.subscription_duration" readonly>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-5"></div>
					<div class="col-sm-7">
						<div class="form-group">
							<label for="">
								<a class="pointer" ng-click="viewParticulars(project_info.particulars)">View Particulars</a>
							</label>
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Subtotal:</label>
						<div class="col-sm-7">
							<div class="form-control input-sm" readonly>@{{ project_info.subtotal | number:2 }}</div>	
							<!-- <input type="text" class="form-control input-sm" ng-model="project_info.subtotal"> -->
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Tax:</label>
						<div class="col-sm-7">
							<div class="form-control input-sm" readonly>@{{ project_info.tax | number:2 }}</div>	
							<!-- <input type="text" class="form-control input-sm" ng-model="project_info.tax"> -->
						</div>
					</div>
				</div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Total:</label>
						<div class="col-sm-7">
							<div class="form-control input-sm" readonly>@{{ project_info.total | number:2 }}</div>	
							<!-- <input type="text" class="form-control input-sm" ng-model="project_info.total"> -->
						</div>
					</div>
				</div>
				<div class="divider"></div>
				<div class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-sm-5">Quotation Number:</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="project_info.quotation_number" readonly>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-sm-5">Quotation Status:</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="status.quotation[project_info.quotation_status].status" readonly>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-sm-5">Bill To:</label>
						<div class="col-sm-7">
							<select class="form-control input-sm" 
								ng-model="project_info.bill_to" 
								ng-options="b.id as b.contact_person for b in billers">
							</select>
						</div>
					</div>

					<div class="form-group">
						<label class="control-label col-sm-5">Code:</label>
						<div class="col-sm-7">
							<input type="text" class="form-control input-sm" ng-model="project_info.generated_code" readonly>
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