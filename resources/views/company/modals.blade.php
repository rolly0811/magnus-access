<div id="modal-document" class="modal fade" role="dialog"><div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Document Details</h4>
      </div>
      <div class="modal-body">
        <form id="formDocument">
          <div class="form-group">
            <label>File</label>
            <input type="file" name="file">
          </div>
          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Type</label>
                <select class="form-control input-sm" ng-options="t as t for t in docTypes track by t" ng-model="document.doc_type" name="doc_type"></select>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Remarks</label>
            <textarea class="form-control input-sm" placeholder="Remarks" ng-model="document.remarks" name="remarks"></textarea>
          </div>
        </form>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" ng-disabled="saving_document"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveDocument()" ng-disabled="saving_document">
          <i class="fa" ng-class="saving_document ? 'fa-circle-o-notch fa-spin' : 'fa-check'"></i> @{{ saving_document ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-user" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">User Details</h4>
      </div>
      <div class="modal-body">
        <form id="formDocument">
          <div class="form-group">
            <label>Name</label>
            <input class="form-control input-sm" ng-model="user.name" placeholder="Enter Full Name" />
          </div>
          <div class="form-group">
            <label>Email</label>
            <input class="form-control input-sm" ng-model="user.email" placeholder="Enter Email Address"/>
          </div>
        </form>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" ng-disabled="saving_user"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveUser()" ng-disabled="saving_user">
          <i class="fa" ng-class="saving_user ? 'fa-circle-o-notch fa-spin' : 'fa-check'"></i> @{{ saving_user ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-directory" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Directory Summary</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Contact Person</label>
              <input class="form-control input-sm" ng-model="directory.contact_person" placeholder="Enter Contact Person Name"/>
            </div>
          </div>
          <!-- <div class="col-sm-6">
            <div class="form-group">
              <label>Status</label>
              <select class="form-control input-sm" ng-model="directory.status" ng-options="s as s for s in directoryStatus"></select>
            </div>
          </div> -->
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Department</label>
              <input class="form-control input-sm" ng-model="directory.department" placeholder="Enter Department Name"/>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Position</label>
              <input class="form-control input-sm" ng-model="directory.position" placeholder="Enter Position"/>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label>Branch Address</label>
              <textarea class="form-control input-sm" ng-model="directory.branch_address" placeholder="Enter Branch Address"></textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <label>Mobile</label>
            <input class="form-control input-sm" ng-model="directory.personal_mobile" placeholder="Enter Mobile Number"/>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Company Mobile</label>
            <input class="form-control input-sm" ng-model="directory.company_mobile" placeholder="Enter Company Mobile Number"/>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Landline</label>
              <input class="form-control input-sm" ng-model="directory.landline" placeholder="Enter Landline Number"/>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Ext</label>
            <input class="form-control input-sm" ng-model="directory.ext" placeholder="Enter Ext"/>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label for="">Call Time</label>
          <input type="text" ng-model="directory.call_time" placeholder="eg. Mon-Fri from 8am to 5pm" class="form-control input-sm">
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Primary Email Address</label>
              <input type="email" class="form-control input-sm" 
                ng-disabled="directory.id" 
                ng-model="directory.primary_email" placeholder="Enter Primay Email Address"/>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Secondary Email Address</label>
              <input type="email" class="form-control input-sm" ng-model="directory.secondary_email" placeholder="Enter Secondary Email Address"/>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label>Remarks</label>
            <textarea class="form-control input-sm" ng-model="directory.remarks" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" ng-disabled="saving_directory"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveDirectory()" ng-disabled="saving_directory">
          <i class="fa" ng-class="saving_directory ? 'fa-circle-o-notch fa-spin' : 'fa-check'"></i> @{{ saving_directory ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-billing" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">@{{ company.details.company_name }}</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Company TIN</label>
          <input class="form-control input-sm" ng-model="company2.tin" placeholder="Enter Company TIN"/>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Tax Type</label>
              <select class="form-control input-sm" ng-options="t.id as t.text for t in taxTypes" ng-model="company2.tax_type"></select>
            </div>
          </div>
          <div class="col-sm-6" ng-if="company2.tax_type == 2">
            <div class="form-group">
              <label>Proof of Non-Vat</label>
              <select class="form-control input-sm" ng-options="t.id as t.name for t in non_vat_types" ng-model="company2.non_vat_type"></select>
            </div>
          </div>
        </div>
        <div class="row" ng-if="company2.tax_type == 2 && company2.non_vat_type">
          <div class="col-sm-6">
            <div class="form-group">
              <label ng-if="company2.non_vat_type == 1">Peza Certificate Number</label>
              <label ng-if="company2.non_vat_type == 2">CERTIFICATE OF TAX EXEMPT NUMBER</label>
              <label ng-if="company2.non_vat_type == 3">BIR CERTIFICATE 2303</label>
              <input class="form-control input-sm" ng-model="company2.certificate_number" placeholder="Certificate Number"/>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Date Issued</label>
              <input type="date" class="form-control input-sm" ng-model="company2.certificate_issue_date_obj" placeholder="MM/DD/YYYY"/>
              <small ng-if="company2.certificate_exp_date">Exp Date : @{{ convertDate(company2.certificate_exp_date) | date: 'MM/dd/yyyy' }}</small>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Will Deduct Withholding Tax (%)</label>
              <input type="number" class="form-control input-sm" ng-model="company2.will_deduct" placeholder="0%">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>Mode Of Payment</label>
              <select class="form-control input-sm" ng-options="p.id as p.text for p in paymentModes" ng-model="company2.payment_mode" placeholder="Select"></select>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Prefered Billing Delivery</label>
              <select class="form-control input-sm" ng-options="b.id as b.text for b in billingDeliveries" ng-model="company2.billing_delivery" placeholder="Select"></select>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label><input type="Checkbox" ng-true-value="1" ng-false-value="0" ng-model="company2.required_po">&nbsp;Our Company Requires Purchase Order Before Any Activation</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveBillingDetails()"><i class="fa fa-check"></i> Save</button>
      </div>
    </div>
  </div>
</div>
<div id="modal-billing-contact" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Billing and Collection Contact Details</h4>
      </div>
      <div class="modal-body">
         <div class="row">
           <div class="col-sm-4">
             <div class="form-group">
                <label>Contact Person</label>
                <input class="form-control input-sm" ng-model="collection.contact_person" placeholder="Enter Contact Person Name">
             </div>
           </div>
           <div class="col-sm-4">
             <div class="form-group">
                <label>Position</label>
                <input class="form-control input-sm" ng-model="collection.position" placeholder="Enter Position">
             </div>
           </div>
           <div class="col-sm-4">
             <div class="form-group">
                <label>Department</label>
                <input class="form-control input-sm" ng-model="collection.department" placeholder="Enter Department">
             </div>
           </div>
         </div>
         <div class="form-group">
           <label>Billing Address</label>
           <textarea class="form-control input-sm" ng-model="collection.billing_address" placeholder="Enter Billing Address"></textarea>
         </div>
         <div class="row">
           <div class="col-sm-6">
            <div class="form-group">
              <label>Primary Email</label>
              <input class="form-control input-sm" type="email" ng-model="collection.primary_email" placeholder="Enter Primary Email Address">
            </div>
           </div>
           <div class="col-sm-6">
             <div class="form-group">
              <label>Secondary Email</label>
              <input class="form-control input-sm" type="email" ng-model="collection.secondary_email" placeholder="Enter Secondary Email Address">
            </div>
           </div>
         </div>
         <div class="row">
           <div class="col-sm-6">
            <div class="form-group">
              <label>Mobile #</label>
              <input class="form-control input-sm" type="text" ng-model="collection.personal_mobile" placeholder="Enter Mobile Number">
            </div>
           </div>
           <div class="col-sm-6">
             <div class="form-group">
              <label>Company Mobile #</label>
              <input class="form-control input-sm" type="text" ng-model="collection.company_mobile" placeholder="Enter Company Mobile Number">
            </div>
           </div>
         </div>
         <div class="row">
          <div class="col-sm-6">
             <div class="form-group">
              <label>Landline</label>
              <input class="form-control input-sm" type="text" ng-model="collection.landline" placeholder="Enter Landline Number">
            </div>
           </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>Ext</label>
              <input class="form-control input-sm" type="text" ng-model="collection.ext" placeholder="Enter Landline Ext">
            </div>
          </div>
         </div>
         <div class="row">
           <div class="col-sm-6">
             <div class="form-group">
               <label>Collection Info</label>
               <select class="form-control input-sm" ng-options="c as c for c in collection_info" ng-model="collection.collection_info"></select>
               <!-- <input class="form-control input-sm" ng-model="collection.collection_info" placeholder="Enter Collection Info"/> -->
             </div>
           </div>
           <div class="col-sm-6">
             <div class="form-group">
               <label>Payment Schedule</label>
               <input class="form-control input-sm" ng-model="collection.collection_schedule" placeholder="eg. Every 10th of the Month"/>
             </div>
           </div>
         </div>
         <div class="form-group">
           <label>Payment Collection Address</label>
           <textarea class="form-control input-sm" placeholder="Enter Payment Collection Address" 
            ng-model="collection.collection_address"></textarea>
         </div>
         <div class="form-group">
           <label>Remarks</label>
           <textarea class="form-control input-sm" placeholder="Enter Remarks" 
            ng-model="collection.remarks"></textarea>
         </div>
         <div class="form-group">
           <label>Special Instruction Remarks</label>
           <textarea class="form-control input-sm" placeholder="Enter Special Instruction Remarks" 
            ng-model="collection.special_instruction"></textarea>
         </div>
         <div class="row">
           <div class="col-sm-6">
             <div class="form-group">
               <div class="input-group">
                  <div class="input-group-btn">
                    <button class="btn btn-sm" 
                      ng-click="toggleCollectionType('billed_to')"
                      ng-class="collection.billed_to == 1 ? 'btn-primary' : 'btn-default'">
                      <i class="fa fa-check"></i>
                    </button>
                  </div>
                  <div class="form-control input-sm">Authorized Signatory/Billed To</div>
               </div>
             </div>
           </div>
           <div class="col-sm-6">
             <div class="form-group">
               <div class="input-group">
                  <div class="input-group-btn">
                    <button class="btn btn-sm" 
                      ng-click="toggleCollectionType('billing')"
                      ng-class="collection.billing == 1 ? 'btn-primary' : 'btn-default'">
                      <i class="fa fa-check"></i>
                    </button>
                  </div>
                  <div class="form-control input-sm">Billing</div>
               </div>
             </div>
           </div>
         </div>
         <div class="row">
           <div class="col-sm-6">
             <div class="form-group">
               <div class="input-group">
                  <div class="input-group-btn">
                    <button class="btn btn-sm btn-default"
                      ng-click="toggleCollectionType('payment_collection')" 
                      ng-class="collection.payment_collection == 1 ? 'btn-primary' : 'btn-default'">
                      <i class="fa fa-check"></i>
                    </button>
                  </div>
                  <div class="form-control input-sm">Collection of Payment</div>
               </div>
             </div>
           </div>
           <div class="col-sm-6">
             <div class="form-group">
               <div class="input-group">
                  <div class="input-group-btn">
                    <button class="btn btn-sm btn-default"
                      ng-click="toggleCollectionType('retrieval')"  
                      ng-class="collection.retrieval == 1 ? 'btn-primary' : 'btn-default'">
                      <i class="fa fa-check"></i>
                    </button>
                  </div>
                  <div class="form-control input-sm">2307 Retrieval</div>
               </div>
             </div>
           </div>
         </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal" ng-disabled="saving_billing_contact">
          <i class="fa fa-close"></i> Close
        </button>
        <button type="button" class="btn btn-primary" ng-click="saveCollectionContact()" ng-disabled="saving_billing_contact">
          <i class="fa" ng-class="saving_billing_contact ? 'fa-circle-o-notch fa-spin' : 'fa-check'"></i> 
          @{{ saving_billing_contact ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-handler-transaction" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Handler Transaction Details</h4>
      </div>
      <div class="modal-body">
        <form id="formDocument">
          <div class="form-group">
            <label>Remarks</label>
            <textarea class="form-control input-sm" ng-model="handler_transaction.remarks" rows="5" placeholder="Enter your remarks here"></textarea>
          </div>
        </form>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveHandlerTransaction()">
          <i class="fa" ng-class="fa-check"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-finance-transaction" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Finance Transaction Details</h4>
      </div>
      <div class="modal-body">
        <form id="formDocument">
          <div class="form-group">
            <label>Remarks</label>
            <textarea class="form-control input-sm" ng-model="finance_transaction.remarks" rows="5" placeholder="Enter your remarks here"></textarea>
          </div>
        </form>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="saveFinanceTransaction()">
          <i class="fa" ng-class="fa-check"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>
<div id="modal-po-details" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Purchase Order Details</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>PO Number</label>
          <input class="form-control input-sm" ng-model="po.po_number">
        </div>
        <div class="form-group">
          <label>Amount</label>
          <input type="number" class="form-control input-sm" ng-model="po.po_amount">
        </div>
        <div class="form-group">
          <label>Date</label>
          <input type="date" class="form-control input-sm" ng-model="po.po_date">
        </div>
        <div class="form-group">
          <label>Remarks</label>
          <textarea class="form-control input-sm" ng-model="po.remarks" rows="5"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button type="button" class="btn btn-primary" ng-click="savePurchaseOrder()">
          <i class="fa" ng-class="fa-check"></i> Save
        </button>
      </div>
    </div>
  </div>
</div>

<div id="modal-resetpassword" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header bg-blue">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Reset Password Link</h4>
      </div>
      <div class="modal-body">
        <div class="alert alert-success">
          <a href="" class="close" data-dismiss="alert">&times;</a>
          <p>Password Link has been sent! <i class="fa fa-check"></i></p>
        </div>
        <div class="form-group">
          <label>Reset Password Link</label>
          <textarea readonly rows="5" class="form-control input-sm" ng-model="password_reset.link"></textarea>
        </div>
      </div>
    </div>
  </div>
</div>