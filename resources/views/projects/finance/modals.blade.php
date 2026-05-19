<div id="datepicker" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">

    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-body">
            <div class="form-group">
                <label for="">@{{ datepicker_title }}</label>
            </div>
            <div uib-datepicker ng-model="date" class="well well-sm" datepicker-options="{showWeeks: false}"></div>
            <button class="btn btn-primary btn-sm btn-block" ng-click="selectDate(date)"><i class="fa fa-check"></i> Select</button>
        </div>
    </div>

  </div>
</div>

<!-- Modal -->
<div id="modalCollection" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Payment Collection Details</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <h4 class="no-margin">Collection Details</h4>
            </div>
            <section>
              <div class="form-group">
                <label for="">SOA Number</label>
                <input type="text" class="form-control input-sm" placeholder="Enter SOA Number" readonly ng-model="project_payment_collection.soa_number"/>
              </div>
              <div class="form-group">
                <label for="">SOA Date</label>
                <div class="form-control input-sm" readonly>@{{ project_payment_collection.soa_date }}</div>
              </div>
              <div class="form-group">
                <label for="">Subtotal</label>
                <div class="form-control input-sm" readonly>@{{ project_payment_collection.soa_subtotal }}</div>
              </div>
              <div class="form-group">
                <label for="">Tax</label>
                <div class="form-control input-sm" readonly>@{{ project_payment_collection.soa_tax }}</div>
              </div>
              <div class="form-group">
                <label for="">Total Amount</label>
                <div class="form-control input-sm" readonly>@{{ project_payment_collection.soa_total }}</div>
              </div>
              <div class="form-group">
                <label for="">Mode of Payment</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.payment_mode" />
              </div>
              <div class="form-group">
                <label for="">Bank</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.bank" />
              </div>
              <div class="form-group">
                <label for="">Check Number</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.check_number" />
              </div>

              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Amount Collected</label>
                    <input type="text" class="form-control input-sm" ng-model="project_payment_collection.amount_collected" />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <label for="">Date Collected</label>
                    <div class="input-group">
                      <input type="text" class="form-control input-sm" readonly ng-change="convertDateToStr(project_payment_collection.date_collected_obj)" ng-model="project_payment_collection.date_collected_obj" uib-datepicker-popup="MM/dd/yyyy" is-open="dateCollectedDP.opened"/>
                      <div class="input-group-btn">
                        <button class="btn btn-sm btn-default" ng-click="dateCollectedDP.opened = true;">
                          <i class="fa fa-calendar"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label for="">Finance Remarks Payment Status</label>
                <select ng-options="r as r for r in finance_remarks" class="form-control input-sm" ng-model="project_payment_collection.finance_remarks"></select>
              </div>
              <div class="row">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="">OR Number</label>
                    <input type="text" ng-model="project_payment_collection.or_number" class="form-control input-sm" placeholder="Enter OR Number" />
                  </div>
                </div>
                <div class="col-sm-8">
                  <div class="form-group">
                    <label for="">OR File</label> 
                    <span ng-if="project_payment_collection.current_or_file">
                      (<a target="_blank" href="/uploads/projects/@{{project_payment_collection.project_id}}/collections/@{{ project_payment_collection.current_or_file }}">@{{ project_payment_collection.or_number }}</a>)
                    </span>
                    <input type="file" file-model="project_payment_collection.or_file" class="form-control input-sm" accept="application/pdf,image/*"/>
                  </div>
                </div>
              </div>
              
            </section>
          </div>
          <div class="col-sm-6">
            <section>
              <div class="form-group">
                <h4 class="no-margin">2307 Details</h4>
              </div>
              <div class="form-group">
                <label for="">Payor's Name</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.payor_name">
                <!-- <select class="form-control input-sm" 
                    ng-model="project_payment_collection.payment_collection_contact_id"
                    ng-change="viewPaymentCollectionContactDetails(project_payment_collection.payment_collection_contact_id)"
                    ng-options="p.id as p.contact_person for p in payment_collections"></select> -->
              </div>
              <div class="form-group">
                <label>Billing Address</label>
                <textarea ng-model="project_payment_collection.billing_address" class="form-control input-sm" rows="5"></textarea>
              </div>
              <div class="form-group">
                <label title="Income Payments Subject to WHT">Income Payments Subject to WHT</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.wht_income_payments" />
              </div>
              <div class="form-group">
                <label>ATC</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.atc" />
              </div>
              <div class="form-group">
                <label>Quarter</label>
                <select class="form-control input-sm" ng-model="project_payment_collection.quarter" ng-options="q as q for q in ['First', 'Second', 'Third', 'Fourth']"></select>
              </div>

              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label>Amount of Income Payments</label>
                    <input type="number" class="form-control input-sm" ng-model="project_payment_collection.income_payment_amount" />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <label>Tax Witheld</label>
                    <input type="number" class="form-control input-sm" ng-model="project_payment_collection.tax_witheld" />
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label>2307 Amount</label>
                <input type="text" class="form-control input-sm" ng-model="project_payment_collection.amount_2307" />
              </div>
              <div class="form-group">
                <label>2307 File Copy</label>
                  <span ng-if="project_payment_collection.current_file_2307">
                    (<a
                      href="/uploads/projects/@{{project_payment_collection.project_id}}/collections/@{{ project_payment_collection.current_file_2307 }}" 
                      target="_blank">View File</a>)
                  </span>
                <input type="file" class="form-control input-sm" file-model="project_payment_collection.file_2307" accept="application/pdf,image/*"/>
              </div>
            </section>
          </div>
        </div>
        <div class="divider"></div>
        <div class="row">
          <div class="col-sm-6"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" ng-click="submitCollection()" ng-disabled="payment_collection_processing">Submit</button>
      </div>
    </div>
  </div>
</div>

<div id="modalSignedSOA" class="modal fade" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-blue">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Signed Statement Of Account</h4>
			</div>
			<div class="modal-body">
				<div class="form-group">
          <label for="">Choose File (.pdf)</label>
					<div class="input-group">
						<input type="text" class="form-control input-sm" readonly ng-model="soa.filename"/>
						<div class="input-group-btn">
              <button class="btn btn-sm btn-default" ng-click="chooseFile()">
                <i class="fa fa-upload"></i>
              </button>
              <input style="display:none;" type="file" 
                accept="application/pdf"
                id="soa-file" 
                file-model="soa.file">
            </div>
					</div>
				</div>
        <div class="form-group">
          <iframe id="i-preview" width="100%" height="800" ng-show="soa.file || soa.signed_quotation">
          
          </iframe>
        </div>
			</div>
			<div class="modal-footer text-right">
				<button class="btn btn-primary" ng-click="submitSignedSOA()" ng-disabled="!soa.file || soa_uploading">
          <i class="fa fa-check"></i> @{{ soa_uploading ? 'Uploading...' : 'Submit' }}
        </button>
			</div>
		</div>
	</div>
</div>