<html>
    <head>
        <title>Magnus Job Fair - Quotation</title>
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
                margin: 3px auto 0px;
            }
            .col-10 {
                width : 83.3333333%;
                float : left;
            }
            .col-1 {
                width : 8.3333333%;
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
                padding : 10px;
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
                padding : 0 3px;
            }
            .text-center {
                text-align : center;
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
            .text-left {
                text-align : left;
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
            .textarea {
                background : #e3e3e3;
                padding : 5px;
                border: 1px solid #ababab;
                font-size: 10px;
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
            table tr td ul {
                margin-left: 15px;
            }
            table tr td {
                vertical-align: top;
            }

        </style>
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-10">
                    <div class="padding">
                        <h4>MAGNUS EVENTUS INC. QUOTATION</h4>
                    </div>
                    <div class="bordered no-border-left no-border-bottom padding-sm">
                        <table width="100%" class="details-tbl font-sm">
                            <tr>
                                <td>
                                    <div class="font-xs">Company Name</div>
                                    <strong>{{ $company->company_name }}</strong>
                                </td>
                                <td></td>
                                <td>
                                    <div class="font-xs">Company TIN</div>
                                    <strong>{{ $company->tin }}</strong>

                                </td>
                            </tr>
                            @if($quotation->authorized_signatory)
                            <tr>
                                <td>
                                    <div class="font-xs">Authorized Signatory</div>
                                    <strong>{{ $quotation->authorized_signatory }}</strong>
                                </td>
                                <td>
                                    <div class="font-xs">Position</div>
                                    <strong>{{ $quotation->position }}</strong>

                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>
                                    <div class="font-xs">Project Requester</div>
                                    <strong>{{ $directory->contact_person }}</strong>
                                </td>
                                <td>
                                    <div class="font-xs">Position</div>
                                    <strong>{{ $directory->position }}</strong> 
                                </td>

                                <td>
                                    <div class="font-xs">Department</div>
                                    <strong>{{ $directory->department }}</strong> 
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <div class="font-xs">Branch Address</div>
                                    <strong>{{ $directory->branch_address }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="font-xs">Email Address</div>
                                    <strong>{{ $directory->primary_email ? $directory->primary_email : 'N/A' }}</strong>
                                </td>
                                <td>
                                    <div class="font-xs">Mobile</div>
                                    <strong>{{ $directory->personal_mobile }}</strong>
                                </td>
                                <td>
                                    <table width="100%">
                                        <tr>
                                            <td class="no-padding">
                                                <div class="font-xs">Landline</div>
                                                <strong>{{ $directory->landline ? $directory->landline : 'N/A' }}</strong>
                                            </td>
                                            <td class="no-padding">
                                                <div class="font-xs">Ext</div>
                                                <strong>{{ $directory->ext ? $directory->ext : 'N/A'  }}</strong>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-2">
                    <div class="padding text-center font-sm">
                        <strong class="font-sm">Quotation No.</strong>
                        <div class="mb-5">
                            <input type="text" class="text-field text-center" value="{{ $quotation->quotation_number }}" readonly>
                        </div>

                        <strong class="font-sm">Quotation Date</strong>
                        <div class="mb-8">
                            <input type="text" class="text-field text-center" value="{{ date('M d, Y', strtotime($quotation->quotation_date)) }}" readonly>
                        </div>
                        <img src="https://access.magnusjobfair.com/template/images/square-logo.png" width="70" alt="">
                    </div>
                </div>
                <div class="clear"></div>
                <div class="divider"></div>
            </div>
            <div class="padding">
                <table class="font-sm items-tbl text-center" width="100%">
                    <thead>
                        <tr class="bg-blue">
                            <td>Item</td>
                            <td>Project Category</td>
                            <td class="text-left" style="width: 600px; font-size:11px;">Particulars</td>
                            <td>Amount</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ $quotation->category }}</td>
                            <td class="text-left" style="line-height:14px; font-size:11px;">{!! $quotation->particulars !!}</td>
                            <td>{{ number_format($quotation->subtotal, 2) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right">Subtotal</td>
                            <td class="bg-light-blue">{{ number_format($quotation->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right">{{ $company->tax_type == 1 ? '12% Vat' : '0% Vat' }}</td>
                            <td class="bg-light-blue">{{ number_format($quotation->tax, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right">Total</td>
                            <td class="bg-light-blue">{{ number_format($quotation->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
                <div class="padding font-xs">
                    <strong>Terms and Conditions : </strong>
                    <ol>
                        <li>This quotation is a contract in which you, the client, Authorizes Magnus Eventus Inc. to perform specific job outlined above. </li>
                        <li>If your company requires Purchase Order, please provide us the details of Purchase Order Number and Purchase Order Amount. No Purchase Order, No Activation. </li>
                        <li>Your signature serves as confirmation of activation of the above stated projects. </li>
                        <li>For PEZA Registered company, failure to submit a copy of your PEZA Certificate with clear details of PEZA NUMBER AND DATE ISSUED will automatically charged with 12% VAT. </li>
                        <li>A separate Statement of Account will be issued after the project has been activated. </li>
                        <li>Signature below also confirm that payment made after the due date shall be charged additional 5% of the balance monthly as a penalty charge.</li>
                        <li>Separate SOA will be issued for the penalty charges.</li>
                        <li>If your company will deduct 2307 withholding tax. Kindly provide a copy upon payment.  No 2307, No Official Receipt will be issued</li>
                        <li>Please provide the Billing details needed so you will be billed correctly. Failure to provide information such as PEZA Number and Date Issued you will be charged with 12% VAT on your Statement of Account. </li>
                        <li>Signature below confirms acceptance of the Requested Project stated herein.</li>
                    </ol>
                </div>
                <div class="row">
                    <div class="col-4">
                        <div class="padding font-sm">
                            <strong>Handler's Remarks</strong>
                            <div class="textarea">
                                {{ $quotation->remarks ? $quotation->remarks : 'N/A' }}
                            </div>
                        </div>
                        <div class="padding font-sm">
                            <strong>Request Details</strong>
                            <div class="textarea">
                                @foreach(json_decode($quotation->request_details) as $key => $r)
                                <div>{{ str_replace('_', ' ', strtoupper($key)) }} : {{ $r }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="padding font-xs">
                            <div class="padding-left  font-bold">
                                <div class="mb-5">Tax Type : <u>&emsp;{{ $company->tax_type ==1 ? 'Vatable' : 'Non-Vatable' }}&emsp;</u></div>
                                @if($company->tax_type == 2)
                                    @if($company->non_vat_type == 1)
                                    <div class="mb-5">
                                        PEZA Number : <u>&emsp;{{ $company->certificate_number ? $company->certificate_number : 'N/A' }}&emsp;</u> &emsp;
                                        Date Issued : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_issue_date)) : 'N/A' }}&emsp;</u>
                                        Exp Date : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_exp_date)) : 'N/A' }}&emsp;</u>
                                    </div>
                                    @elseif($company->non_vat_type == 2)
                                    <div class="mb-5">
                                        Non-Expense # : <u>&emsp;{{ $company->certificate_number ? $company->certificate_number : 'N/A' }}&emsp;</u> &emsp;
                                        Date Issued : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_issue_date)) : 'N/A' }}&emsp;</u>
                                        Exp : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_exp_date)) : 'N/A' }}&emsp;</u>
                                    </div>
                                    @elseif($company->non_vat_type == 3)
                                    <div class="mb-5">
                                        BIR 2023 # : <u>&emsp;{{ $company->certificate_number ? $company->certificate_number : 'N/A' }}&emsp;</u> &emsp;
                                        Date Issued : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_issue_date)) : 'N/A' }}&emsp;</u>
                                        Exp : <u>&emsp;{{ $company->certificate_issue_date ? date('M d, Y', strtotime($company->certificate_exp_date)) : 'N/A' }}&emsp;</u>
                                    </div>
                                    @endif
                                @endif
                                
                                <div class="mb-5">
                                    Please indicate the percentage of the withholding tax : <u>&emsp;{{ $company->will_deduct ? $company->will_deduct . '%' : 'N/A' }}&emsp;&emsp;</u>
                                </div>
                                <div class="mb-5">
                                    Company required PURCHASE ORDER: <u>&emsp;{{ $company->required_po ? 'YES' : 'NO' }}&emsp;&emsp;</u>
                                </div>
                                <div class="mb-5">
                                    Purchase Order Number: {{ $quotation->po_number ? $quotation->po_number : '____________________' }} &emsp;
                                    Purchase Order Amount: {{ $quotation->po_amount ? number_format($quotation->po_amount) : '________' }}
                                </div>
                                <div class="mb-5">
                                    Mode of Payment : ______________________________________
                                </div>
                                <div class="mb-5">
                                    Prefered Billing Delivery : ________________________________
                                </divauthorized_signatory>
                            </div>
                            <p> 
                                PLEASE UPDATE YOUR BILLING & COLLECTION DETAILS. AND INDICATE THE RIGHT PERSON TO WHOM WE CAN ADDRESS THE BILLING.  THE NAME THAT YOU WILL INDICATE BELOW WILL BE ADDRESSEE OF YOUR STATEMENT OF ACCOUNT. 
                            </p>
                            <!-- <div class="mb-5">
                                @if($quotation->bill_to)
                                Bill To : <u>&emsp;&emsp;{{ $quotation->bill_to }}&emsp;&emsp;</u>&emsp;
                                @else
                                Bill To : <u>{{ $quotation->authorized_signatory }}</u>
                                @endif
                            </div> -->
                        </div>
                    </div>
                    <div class="clear"></div>
                </div>
                
                <div class="row font-sm">
                    <div class="col-4">
                        FCode : {{ $quotation->fcode }}
                    </div>
                    <div class="col-4">
                        <div style="position:relative">
                            Handler : {{ $quotation->handler_name }}
                            <img src="http://access.magnusjobfair.com/uploads/s/{{ $quotation->handler_id }}.png" height="50" alt="" style="position:absolute; top: -30px; left:10px;">
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="signature">
                            <br>
                        </div>
                        <div class="text-center font-sm">NAME OVER SIGNATURE / Date</div>
                    </div>
                    <div class="clear"></div>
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
                                    <td colspan="2"></td>
                                    <td colspan="2">Please deposit your payment to BDO:</td>
                                </tr>
                                <tr>
                                    <td>Company: Magnus Eventus Inc</td>
                                    <td>TIN Number: 007-649-181-000</td>
                                    <td>Account Name : MAGNUS EVENTUS INC</td>
                                    <td>Account Number: 5630181387</td>
                                </tr>
                                <tr>
                                    <td colspan="2">Address: 1-B Matulungin Street, Brgy. Central, Quezon City</td>
                                    <td>Account Type: PESO Savings</td>
                                    <td>Bank: BDO Unibank, Inc.</td>
                                </tr>
                                <tr>
                                    <td>Tel Nos: +632 88718997</td>
                                    <td>Mobile: +639178624687</td>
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