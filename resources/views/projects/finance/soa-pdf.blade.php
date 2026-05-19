<html>
    <head>
        <title>Magnus Job Fair - Statement of Account</title>
        <style>
            *{
                margin : 0px;
                padding : 0px;
            }
            body {
                font-family: sans-serif;
            }
            .container {
                width : 800px;
                border : 3px solid #002e91;
                margin: 10px auto 0px;
            }
            .col-10 {
                width : 83.3333333%;
                float : left;
            }
            .col-2 {
                width : 16.6666666%;
                float : left;
            }
            .col-3 {
                width : 25%;
                float : left;
            }
            .col-4 {
                width : 33.333333333%;
                float : left;
            }
            .col-5 {
                width : 41.66666666%;
                float : left;
            }
            .col-6 {
                width : 50%;
                float: left;
            }
            .col-7 {
                width : 58.33333333%;
                float : left;
            }
            .padding {
                padding : 5px;
            }
            .clear {
                clear:both;
            }
            h2 {
                margin : 0px;
                font-size: 20px;
            }
            .font-sm {
                font-size : 12px;
            }
            .bordered {
                border : 3px solid #002e91;
            }
            .no-border-top {
                border-top : 0px;
            }
            .no-border-left {
                border-left : 0px;
            }
            .no-border-right {
                border-right : 0px;
            }
            .no-border-bottom {
                border-bottom : 0px;
            }
            .details-tbl tr td {
                padding : 1px 2px;
            }
            .text-center {
                text-align : center;
            }
            .text-left {
                text-align : left;
            }
            .text-field {
                width : 100%;
                padding : 2px 2px;
            }
            .text-field[readonly] {
                background : #e3e3e3;
            }
            .mt-5 {
                margin-top : 5px;
            }
            .mb-5 {
                margin-bottom : 5px;
            }
            .mb-8 {
                margin-bottom : 8px;
            }
            .divider {
                height : 3px;
                background : #002e91;
            }
            .items-tbl tr td{
                padding : 5px;
            }
            thead .bg-blue {
                background : #002e91;
                color : #fff;
            }
            .items-tbl tbody tr:nth-child(odd) {
                background : #dee0ff;
            }
            .items-tbl tbody tr:nth-child(even) {
                background : #fff;
            }
            .text-right {
                text-align : right;
            }
            .bg-light-blue {
                background : #f2f3ff;
            }
            .font-xs {
                font-size: 10px;
            }
            .font-xxs {
                font-size: 9px;
            }
            ol li {
                padding : 2px;
            }
            .no-resize {
                resize:none;
            }
            textarea[readonly] {
                background : #e3e3e3;
            }
            .form-control {
                width : 100%;
                padding : 5px;
            }
            .with-border {
                border-bottom : 1px solid #7d7d7d;
            }
            .font-bold {
                font-weight : bold;
            }
            .padding-left {
                padding-left : 15px;
            }
            .uppercase {
                text-transform : uppercase;
            }
            .signature {
                border-bottom : 1px solid #000;
                text-align: center;
            }
            .footer-logo-cont {
                width : 60px;
                float : left;
            }
            .footer-content {
                width : 740px;
                float : left;
            }
            p {
                margin : 10px 0px;
            }
            .padding-sm {
                padding : 5px;
            }
            .no-padding {
                padding : 0px;
            }

        </style>
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-10">
                    <div class="padding">
                        <h2>MAGNUS EVENTUS INC. STATEMENT OF ACCOUNT</h2>
                    </div>
                    <div class="bordered no-border-left no-border-bottom padding">
                        <table class="details-tbl font-sm" style="width: 100%;">
                            <tr>
                                <td colspan="1" style="width: 120px;">
                                    <div class="font-xs">Company Name</div>
                                    <strong>{{ $soa->company_name }}</strong>
                                </td>
                                <td colspan="2">
                                    <div class="font-xs">Company TIN </div>
                                    <strong>{{ $soa->tin }}</strong> 
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-xs">Authorized Signatory/Bill To</div>
                                     <strong>{{ $soa->authorized_signatory }}</strong>
                                </td>
                                <td>
                                    <div class="font-xs">
                                        Position
                                    </div>
                                    <strong>{{ $soa->position }}</strong></td>
                                <td>
                                    <div class="font-xs">
                                        Department
                                    </div>
                                    <strong>{{ $soa->department }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <div class="font-xs">Billing Address</div>
                                    <strong>{{ $soa->billing_address }}</strong>
                                </td>
                            </tr>
                            @if($soa->business_style)
                            <tr>
                                <td colspan="3">
                                    <div class="font-xs">Business Style</div>
                                    <strong>{{ $soa->business_style }}</strong>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>    
                                    <div class="font-xs">Email Address</div>
                                    <strong>{{ $soa->primary_email ? $soa->primary_email : 'N/A' }}</strong>
                                </td>
                                <td>
                                    <div class="font-xs">Mobile</div>
                                    <strong>{{ $soa->personal_mobile }}</strong></td>
                                <td>
                                    <table>
                                        <tr>
                                            <td>
                                                <div class="font-xs">Landline</div>
                                                <strong>{{ $soa->landline ? $soa->landline : 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <div class="font-xs">Ext</div>
                                                <strong>{{ $soa->ext ? $soa->ext : 'N/A' }}</strong>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <div class="font-xs">
                                        Contact Person
                                    </div>
                                    <strong>{{ $soa->contact_person }}</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-2">
                    <div class="padding text-center font-sm">
                        <strong class="font-xs">SOA No.</strong>
                        <div class="mb-5">
                            <input type="text" class="text-field text-center" value="{{ $soa->soa_number }}" readonly>
                        </div>

                        <strong class="font-xs">SOA Date</strong>
                        <div class="mb-5">
                            <input type="text" class="text-field text-center" value="{{ date('M d, Y', strtotime($soa->soa_date)) }}" readonly>
                        </div>

                        <strong class="font-xs">Payment Due Date</strong>
                        <div class="mb-5">
                            <input type="text" class="text-field text-center" value="{{ $soa->soa_due_date ? date('M d, Y', strtotime($soa->soa_due_date)) : 'N/A' }}" readonly>
                        </div>
                        
                        <img src="http://access.magnusjobfair.com/template/images/square-logo.png" width="80" alt="">
                    </div>
                </div>
                <div class="clear"></div>
                <div class="divider"></div>
            </div>
            <div class="bordered no-border-left no-border-top no-border-right padding">
                <table class="details-tbl font-sm" style="width: 100%;">
                    <tr>
                        <td>Quotation Number : <strong>{{ $soa->quotation_number }}</strong></td>
                        <td>Tax Type : <strong>{{ isset($tax_types[$soa->tax_type]) ? $tax_types[$soa->tax_type] : 'N/A' }}</strong></td>
                        <td>Withholding Tax Deduction : <strong>{{ $soa->will_deduct ? $soa->will_deduct . '%' : 'N/A' }}</strong></td>
                        <td>PO Number : <strong>{{ $soa->po_number ? $soa->po_number : 'No P.O.' }}</strong></td>
                    </tr>
                    @if($soa->tax_type == 1)
                    <tr>
                        <td>Quotation Date : <strong>{{ $soa->quotation_date }}</strong></td>
                        <td>Peza Number : <strong>N/A</strong></td>
                        <td>Peza Date : <strong>N/A</strong></td>
                        <td>PO Amount : <strong>{{ $soa->po_amount ? number_format($soa->po_amount, 2) : 0 }}</strong></td>
                    </tr>
                    @elseif($soa->tax_type == 2)
                        @if($soa->non_vat_type == 1)
                        <tr>
                            <td>Quotation Date : <strong>{{ $soa->quotation_date }}</strong></td>
                            <td>Peza Number : <strong>{{ $soa->certificate_number }}</strong></td>
                            <td>Issue Date : <strong>{{ date('M d, Y', strtotime($soa->certificate_issue_date)) }}</strong></td>
                            <td>PO Amount : <strong>{{ $soa->po_amount ? number_format($soa->po_amount, 2) : 0 }}</strong></td>
                        </tr>
                        @elseif($soa->non_vat_type == 2)
                        <tr>
                            <td>Quotation Date : <strong>{{ $soa->quotation_date }}</strong></td>
                            <td>Tax Excempt Number : <strong>{{ $soa->certificate_number }}</strong></td>
                            <td>Issue Date : <strong>{{ date('M d, Y', strtotime($soa->certificate_issue_date)) }}</strong></td>
                            <td>PO Amount : <strong>{{ $soa->po_amount ? number_format($soa->po_amount, 2) : 0 }}</strong></td>
                        </tr>
                        @elseif($soa->non_vat_type == 3)
                        <tr>
                            <td>Quotation Date : <strong>{{ $soa->quotation_date }}</strong></td>
                            <td>Bir Cert Number : <strong>{{ $soa->certificate_number }}</strong></td>
                            <td>Issue Date : <strong>{{ date('M d, Y', strtotime($soa->certificate_issue_date)) }}</strong></td>
                            <td>PO Amount : <strong>{{ $soa->po_amount ? number_format($soa->po_amount, 2) : 0 }}</strong></td>
                        </tr>
                        @endif
                    @endif
                    <tr>
                        <td>Handler : <strong>{{ $soa->quotations_handler }}</strong></td>
                        <td>Payment Mode : <strong>{{ $soa->payment_mode ? $payment_modes[$soa->payment_mode] : 'N/A' }}</strong></td>
                        <td>Notes : {{ $soa->additional_notes }}</td>
                        <td>Remaining PO Amount : <strong>{{ $soa->po_amount ? number_format($soa->po_amount - $soa->soa_total, 2) : 0 }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="padding">
                <table class="font-sm items-tbl text-center" width="100%">
                    <thead>
                        <tr class="bg-blue">
                            <td>Item</td>
                            <td>Project Category</td>
                            <td>Particulars</td>
                            <td>Amount</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ $soa->category }}</td>
                            <td class="text-left">
                                <!-- @if($soa->category_id != 4)
                                <div><strong>Event ID :</strong> {{ $soa->event_id }}</div>
                                <div><strong>Event Title :</strong> {{ $soa->title }}</div>
                                <div><strong>Date(s) :</strong> {{ $soa->dates }}</div>
                                <div><strong>Location :</strong> {{ $soa->location }}</div>
                                @else
                                <div><strong>Request Type :</strong> {{ $soa->request_type }}</div>
                                <div><strong>Request Accomplishment :</strong> {{ $soa->project_request_accomplishment }}</div>
                                @endif
                                <div><strong>Package Type :</strong> {{ $soa->package_type == 1 ? 'Major Sponsor' : ($soa->package_type == 2 ? 'Event Partner' : 'Exhibitor') }}</div> -->
                                <div style="font-size : 11px;">{!! $soa->particulars !!}</div>
                            </td>
                            <td>{{ number_format($soa->soa_subtotal, 2) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right">Subtotal</td>
                            <td class="bg-light-blue">{{ number_format($soa->soa_subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right">12% Vat</td>
                            <td class="bg-light-blue">{{ number_format($soa->soa_tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right">Total</td>
                            <td class="bg-light-blue">{{ number_format($soa->soa_total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="font-sm">
                    Amount in Words : <strong>{{ ucwords($soa->worded_amount) }}</strong>
                </div>
                <br>
                <div class="row font-sm">
                    <div style="padding-left: 30px;">
                        <ol>
                            <li>Official Receipt will be issued upon release of FULL PAYMENT. </li>
                            <li>If your company will deduct withholding tax please provide us a copy of BIR Form 2307 or Certificate of Creditable Tax Withheld. </li>
                            <li>Signature below also confirm that payment made after the due date, will incur a penalty charge of 5% monthly interest. Separate SOA will be issued for the penalty charges. </li>
                            <li>Please sign and send it back to us via electronic transmission using Magnus Job Fair system.  </li>
                        </ol>
                    </div>
                </div>
                <br/>
                <div class="row font-sm">
                    <div class="col-6"></div>
                    <div class="col-6">
                    </div>
                    <div class="clear"></div>
                </div>
                <div class="row font-sm">
                    FCode : <strong>{{ $soa->fcode }}</strong>
                </div>
                <br>
                <div class="row font-sm">
                    <table width="100%">
                        <tr>
                            <td>
                                <div style="position:relative">
                                    Prepared By :  <strong>Pamela Martinez</strong>
                                    <img src="http://access.magnusjobfair.com/uploads/s/7846.png" height="50" alt="" style="position:absolute; top: -40px; right: 30px;">
                                </div>
                            </td>
                            <td>
                                <div style="position:relative">
                                    Finance Head : <strong>Flora De Leon</strong>
                                    <img src="http://access.magnusjobfair.com/uploads/s/flora.png" height="50" alt="" style="position:absolute; top: -40px; right: 30px;">
                                </div>
                            </td>
                            <td class="text-right">Auhorized Signatory :</td>
                            <td><div class="text-center with-border"></div></td>
                            <td class="text-center">________</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="font-xs text-center">Signature Over Printed Name</td>
                            <td class="text-center font-xs">Date</td>
                        </tr>
                    </table>
                </div>

            </div>
            <div class="divider"></div>
            <footer class="footer">
                <div class="footer-logo-cont">
                    <div class="padding-sm">
                        <img style="margin-top: 10px;" src="http://access.magnusjobfair.com/template/images/circle-logo.png" width="50">
                    </div>
                </div>
                <div class="footer-content">
                    <div class="padding-sm">
                        <table style="table-layout: fixed; margin-top : 5px;" class="font-xxs" width="100%">
                            <tbody>
                                <tr>
                                    <td colspan="2"><strong>Thank you for your business!</strong></td>
                                    <td colspan="2">Please deposit your payment to BDO:</td>
                                </tr>
                                <tr>
                                    <td>Company: Magnus Eventus Inc</td>
                                    <td>TIN Number: 007-649-181-000</td>
                                    <td>Account Name : MAGNUS EVENTUS INC</td>
                                    <td>Account Number: 5630181387</td>
                                </tr>
                                <tr>
                                    <td colspan="2">Address: 1-B Matulungin St. Barangay Central, Quezon City 1100</td>
                                    <td>Account Type: PESO Savings</td>
                                    <td>Bank: BDO Unibank, Inc.</td>
                                </tr>
                                <tr>
                                    <td>Tel Nos: 02-88718667</td>
                                    <td>Mobile: 09178624687</td>
                                    <td>Branch: ABS-CBN Mother Ignacia</td>
                                    <td>Swift Code: BNORPHMM</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="clear"></div>
            </footer>
        </div>
    </body>
</html>