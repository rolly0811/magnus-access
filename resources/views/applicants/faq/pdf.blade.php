<?php
    function getAge($birthdate)
    {
        $now = date_create(date('Y-m-d'));
        $birthdate = date_create($birthdate);
    
        $days = date_diff($now, $birthdate, true);
    
        return $days->format('%y');
    }
    
?>
<html>
    <head>
        <title>{{ $applicant->lastname }} {{ $applicant->firstname }} | FAQ</title>
        <style>
            *{
                margin : 0px;
                padding : 0px;
            }
            body {
                font-family: sans-serif;
                font-size : 13px;
            }
            .container {
                padding : 0 20px 0 40px;
            }
            .table-bordered {
                border: 1px solid #f4f4f4;
            }
            .bg-gray {
                color: #000;
                background-color: #d2d6de !important;
            }
            table {
                border-spacing: 0;
                border-collapse: collapse;
            }
            table td {
                padding : 5px;
            }
            .table-bordered>thead>tr>th, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td {
                border: 1px solid #f4f4f4;
            }
            tr {
                display: table-row;
                vertical-align: inherit;
                border-color: inherit;
            }
            .text-center {
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div style="text-align : right;">
                <img src="https://access.magnusjobfair.com/template/images/square-logo.png" height="60" alt="">
            </div>
            <br>
            <table style="width: 100%;" class="table table-bordered">
                <tbody>
                    <tr class="bg-gray">
                        <th colspan="4">
                            <h4 style="margin : 5px 0px;">APPLICANT DETAILS</h4>
                        </th>
                    </tr>
                    <tr>
                        <td><div>Name:</div> <strong>{{ $applicant->firstname }} {{ $applicant->lastname }}</strong></td>
                        <td><div>Birthdate:</div> <strong>{{ date('M/d/Y', strtotime($applicant->birthdate)) }}</strong></td>
                        <td><div>Age:</div> <strong>{{ getAge($applicant->birthdate) }}</strong></td>
                        <td><div>Employment Status:</div> <strong>{{ $applicant->employment_status }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            Primary Email: <strong>{{ $applicant->primary_email }}</strong>
                        </td>
                        <td colspan="2">
                            Secondary Email: <strong>{{ $applicant->secondary_email }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            Primary Mobile: <strong>{{ $applicant->primary_mobile }}</strong>
                        </td>
                        <td colspan="2">
                            Secondary Mobile: <strong>{{ $applicant->secondary_mobile }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            Home Address: <strong>{{ $applicant->home_address }}</strong>
                        </td>
                        <td>
                            ZIP Code: <strong>{{ $applicant->zip_code }}</strong>
                        </td>
                        <td>
                            City: <strong>{{ $applicant->city }}</strong>
                        </td>
                    </tr>
                    <tr class="bg-gray">
                        <th colspan="4">
                            <h4 style="margin : 5px 0px;">EDUCATIONAL BACKGROUND</h4>
                        </th>
                    </tr>
                    <tr>
                        <td colspan="2">
                            School: <strong>{{ $applicant->school }}</strong>
                        </td>
                        <td>
                            Course: <strong>{{ $applicant->course }}</strong>
                        </td>
                        <td>
                            SY: <strong>{{ $applicant->sy_start }} - {{ $applicant->sy_end }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            Highest Educational Attainment : <strong>{{ $applicant->educational_attainment }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 160px; vertical-align:top;">
                            <input type="checkbox" style="vertical-align:top" {{ $applicant->diploma ? 'checked' : '' }}> TOR/Diploma/Cert
                        </td>
                        <td colspan="3">
                            <div>Government IDs</div>
                            <?php $ids = json_decode($applicant->govt_ids, true);?>
                            <table style="width: 100%;">
                                <tr>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[1]) && $ids[1] ? 'checked' : '' }}> SSS
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[2]) && $ids[2] ? 'checked' : '' }}> TIN
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[3]) && $ids[3] ? 'checked' : '' }}> Driver's License
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[4]) && $ids[4] ? 'checked' : '' }}> PRC
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[5]) && $ids[5] ? 'checked' : '' }}> Philhealth
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[6]) && $ids[6] ? 'checked' : '' }}> Voter's ID
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[7]) && $ids[7] ? 'checked' : '' }}> NBI Clearance
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[8]) && $ids[8] ? 'checked' : '' }}> NBI ID
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[9]) && $ids[9] ? 'checked' : '' }}> UMID
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[10]) && $ids[10] ? 'checked' : '' }}> OWWA E-Card 
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[11]) && $ids[11] ? 'checked' : '' }}> GSIS Card
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[12]) && $ids[12] ? 'checked' : '' }}> Senior Citizen ID
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[13]) && $ids[13] ? 'checked' : '' }}> PWD ID
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[14]) && $ids[14] ? 'checked' : '' }}> Philippine Postal ID
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[15]) && $ids[15] ? 'checked' : '' }}> Passport
                                    </td>
                                    <td>
                                        <input type="checkbox" style="vertical-align:bottom" {{ isset($ids[16]) && $ids[16] ? 'checked' : '' }}> Voter’s ID
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="table table-bordered" style="width: 100%;">
                <tbody>
                    <tr class="bg-gray">
                        <th colspan="6">
                            <h4 style="margin : 5px 0px;">WORK EXPERIENCE</h4>
                        </th>
                    </tr>
                    @if(count($experiences))
                    <tr>
                        <th>Industry</th>
                        <th>Company</th>
                        <th>Site</th>
                        <th>Position</th>
                        <th>Start-End</th>
                        <th>Monthly Salary</th>
                    </tr>
                    @else
                    <tr>
                        <td colspan="6">No Records Found.</td>
                    </tr>
                    @endif
                    @foreach($experiences as $ex)
                    <tr class="text-center">
                        <td>
                            {{ $ex->industry }}
                        </td>
                        <td>
                            {{ $ex->company }}
                        </td>
                        <td>
                            {{ $ex->site }}
                        </td>
                        <td>
                            {{ $ex->position }}
                        </td>
                        <td>
                            {{ date('m/Y', strtotime($ex->start_date)) }} - {{ $ex->end_date ? date('m/Y', strtotime($ex->end_date)) : 'PRESENT' }}
                        </td>
                        <td>
                            {{ $ex->salary }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <table style="width: 100%;" class="table table-bordered">
                <tr>
                    <td>
                        Expected Monthly Salary: <strong>{{ $applicant->expected_salary }}</strong>
                    </td>
                    <td>
                        {{ $applicant->expected_salary_negotiable ? 'Negotiable' : 'Non-Negotiable' }}
                    </td>
                </tr>
                <tr>
                    <td>
                        Amenable to work ON-Site: <strong>{{ $applicant->can_work_onsite ? 'YES' : 'NO' }}</strong>
                    </td>
                    <td>
                        Work from Home: <strong>{{ $applicant->work_from_home ? 'YES' : 'NO' }}</strong>
                    </td>
                </tr>
                <tr>
                    <td>
                        Preferred Work-Shift: <strong>{{ $applicant->preferred_shift }}</strong>
                    </td>
                    <td>
                        Availability for Employment: <strong>{{ $applicant->employment_availability }}</strong>
                    </td>
                </tr>
                <tr>
                    <td>
                        Willing to travel for Business:  <strong>{{ $applicant->travel ? 'YES' : 'NO' }}</strong>
                    </td>
                    <td>
                        Willing to do Field Work:  <strong>{{ $applicant->field_work ? 'YES' : 'NO' }}</strong>
                    </td>
                </tr>
                <tr>
                    <td>
                        Previous Employee?:  <strong>{{ $applicant->prev_employee ? 'YES' : 'NO' }}</strong>
                        @if($applicant->prev_employee)
                        <div style="margin-top : 5px; font-size: 13px;">
                            {{ $applicant->prev_employee_position }} - {{ date('m/d/Y', strtotime($applicant->prev_employee_date)) }}
                        </div>
                        @endif
                    </td>
                    <td>
                        Previous Application?:  <strong>{{ $applicant->prev_application ? 'YES' : 'NO' }}</strong>
                        @if($applicant->prev_application)
                        <div style="margin-top : 5px; font-size: 13px;">
                            {{ date('m/d/Y', strtotime($applicant->prev_application_date)) }}
                        </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>
                        Willing to Relocate:  <strong>{{ $applicant->relocate ? 'YES' : 'NO' }}</strong>
                    </td>
                    <td>
                    </td>
                </tr>

                <tr class="bg-gray">
                    <th colspan="2">
                        <h4 style="margin : 5px 0px;">ADDITIONAL QUESTIONS</h4>
                    </th>
                </tr>
                @foreach($questions as $q)
                <tr>
                    <td colspan="2">
                        {{ $q->question }}: <strong>{{ $q->answer }}</strong>
                    </td>
                </tr>
                @endforeach
            </table>
            
        </div>
    </body>
</html>