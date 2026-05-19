@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    About the Company
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">New Company</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="companyEditController">
  <form method="post" name="companyForm" enctype="multipart/form-data">
  	<div class="box box-primary">
  		<div class="box-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label>Company Name*</label>
              <input class="form-control input-sm" placeholder="Company Name" ng-model="company.company_name"  name="company_name" required/>
            </div>
            <div class="form-group">
              <label>Office Address*</label>
              <input class="form-control input-sm" placeholder="Office Address" ng-model="company.office_address"  name="office_address" required/>
            </div>
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>City/Municipality*</label>
                  <select class="form-control input-sm" 
                    ng-model="company.office_municipality" name="office_municipality"
                    ng-options="c.city_name as c.city_name for c in address_options.cities"
                    required>
                  </select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>Province*</label>
                  <select class="form-control input-sm" 
                    ng-model="company.office_province" 
                    ng-options="p.province_name as p.province_name for p in address_options.provinces" 
                    name="office_province"
                    required>
                  </select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>Country*</label>
                  <select class="form-control input-sm" 
                    ng-model="company.office_country" name="office_country"
                    ng-options="p.country_code as p.country_description for p in address_options.countries" 
                    required>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Contact Numbers</label>
                  <input class="form-control input-sm" placeholder="Contact Numbers" ng-model="company.contact_numbers"  name="contact_numbers"/>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Company Email</label>
                  <input class="form-control input-sm" type="text" placeholder="Public Company Email Address" ng-model="company.company_email"  name="company_email"/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Industry</label>
                  <select class="form-control input-sm" ng-model="company.industry_id" ng-options="i.id as i.industry for i in industries"></select>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Specify</label>
                  <input type="text" ng-disabled="company.industry_id != 35" class="form-control input-sm" ng-model="company.other_industry">
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Website</label>
                  <input type="text" class="form-control input-sm" placeholder="https://www.companyname.com" ng-model="company.website" name="website">
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Social Media Link</label>
                  <input type="text" class="form-control input-sm" placeholder="Enter your Social Media Link" ng-model="company.social_media" name="social_media">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Company Profile</label>
              <textarea placeholder="Company Profile" class="form-control input-sm ng-editor" name="company_profile"></textarea>
            </div>
            <div class="form-group">
              <label>Special Instruction Remarks</label>
              <textarea class="form-control input-sm" ng-model="company.special_instruction"  name="special_instruction"></textarea>
            </div>
            <div class="form-group">
              <label>Logo*</label>
              <input type="file" file-model="logo" name="logo" style="display:block;" accept=".jpg, .png" required>
            </div>
          </div>
          <!-- <div class="col-sm-6">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label>Company TIN*</label>
                  <input class="form-control input-sm" ng-model="company.tin" placeholder="Company Tax Identification Number"/>
                </div>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <label>Tax Type*</label>
                  <select class="form-control input-sm"  ng-model="company.tax_type" name="tax_type">
                    <option ng-value="1" value="1">VATABLE 12%</option>
                    <option ng-value="2" value="2">NON-VATABLE</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-3" ng-if="company.tax_type == 2">
                <div class="form-group">
                  <label for="">PROOF OF NON-VAT</label>
                  <select name="non_vat_type" 
                    class="form-control input-sm" 
                    ng-model="company.non_vat_type"
                    ng-options="p.id as p.name for p in non_vat_types" ng-change="resetCertificate()"></select>
                </div>
              </div>
            </div>
            
            <section ng-if="company.tax_type == 2">
              <div class="row">
                <div class="col-sm-6">
                  <label for="" ng-if="company.non_vat_type == 1">PEZA CERTIFICATE NUMBER</label>
                  <label for="" ng-if="company.non_vat_type == 2">CERTIFICATE OF TAX EXEMPT NUMBER</label>
                  <label for="" ng-if="company.non_vat_type == 3">BIR CERTIFICATE 2303</label>
                  <input type="text" placeholder="Enter certificate number" class="form-control input-sm" ng-model="company.certificate_number">
                </div>
                <div class="col-sm-3">
                  <label for="">DATE ISSUED</label>
                  <input type="date" onkeydown="return false;" class="form-control input-sm" ng-model="company.certificate_issue_date">
                </div>
                <div class="col-sm-3" ng-if="company.non_vat_type != 3">
                  <label for="">EXPIRATION DATE</label>
                  <input type="date" onkeydown="return false;" class="form-control input-sm" ng-model="company.certificate_exp_date" readonly>
                </div>
              </div>
            </section>
          </div> -->
        </div>
  		</div>
      <div class="box-footer text-right">
        <button type="button" class="btn btn-primary" ng-disabled="saving || !companyForm.$valid" ng-click="saveCompany()">
          <i class="fa fa-check"></i> @{{ saving ? 'Saving...' : 'Save Company' }}
        </button>
      </div>
  	</div>
  </form>
</section>
@endsection