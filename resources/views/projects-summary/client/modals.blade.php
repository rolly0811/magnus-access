<div id="modalSOA" class="modal fade" role="dialog">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-blue">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Upload Signed SOA</h4>
         </div>
         <div class="modal-body">
            <div class="row">
                <div class="col-sm-6">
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
                </div>
            </div>
            <div class="form-group">
               <iframe id="i-preview" width="100%" height="500" ng-show="soa.file || soa.signed_soa">
               </iframe>
            </div>
         </div>
         <div class="modal-footer text-right">
            <button class="btn btn-primary" ng-click="submitSignedSOA()" ng-disabled="!soa.filename">
            <i class="fa fa-check"></i> Submit
            </button>
         </div>
      </div>
   </div>
</div>