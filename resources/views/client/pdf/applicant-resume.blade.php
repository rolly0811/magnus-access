<html>
	<head>
		<style>
			@page { margin: 20px 30px; }
			body{
				font-family: sans-serif;
				font-size : 13px;
				position: relative;
			}
			h1, h2, h3, h4, h5 {
				margin : 0px;
			}
			input[type=checkbox] {
				vertical-align: bottom;
			}
			.clear {
				clear:both;
			}
			.col-sm-1 {
				width : 8.333333%; float: left;
			}
			.col-sm-2 {
				width : 16.666666%; float: left;
			}
			.col-sm-3 {
				width : 25%; float: left;
			}
			.col-sm-4 {
				width : 33.3333333%; float: left;
			}
			.col-sm-5 {
				width : 41.6666666%; float: left;
			}
			.col-sm-6 {
				width : 50%;float: left;
			}
			.col-sm-7 {
				width : 58.3333333%; float: left;
			}
			.col-sm-7 {
				width : 58.3333333%; float: left;
			}
			.col-sm-8 {
				width : 66.6666666%; float: left;
			}
			.col-sm-9 {
				width : 75%; float: left;
			}
			.col-sm-10 {
				width : 83.3333333%; float: left;
			}
			.col-sm-11 {
				width : 91.6666666%; float: left;
			}
			.col-sm-12 {
				width : 100%; float: left;
			}
			.image-cont {
				width: 100%; height : 192px; border: 1px solid #cccccc; overflow: hidden;
			}
			.text-right {
				text-align : right;
			}
			.text-center {
				text-align: center;
			}
			.text-left {
				text-align: left !important;
			}
			.mt-15 {
				margin-top: 15px;
			}
			.divider {
				height : 2px; background: #5c5c5c; margin : 10px 0px;
			}
			table td {
				padding : 2px 0;
			}
			.horizontal-list {
				padding : 0px;
			}
			.horizontal-list li{
				display: inline-block;
			}
			.horizontal-list>li::after{
				content : ", ";
			}
			.horizontal-list>li:last-child::after{
				content : "";
			}
			.mt-15 {
				margin-top : 15px;
			}
			.text-sm {
				font-size : 12px;
			}
			.pa-5 {
				padding : 5px;
			}
			.border-top {
				border-top : 2px solid #000;
			}
			.pl-15 {
				padding-left : 15px;
			}

		</style>
	</head>
	<body>
		<div class="row">
			<div class="col-sm-9">
				<div class="text-center">
				</div>
				<div class="mt-15">
					<table width="100%">
						<tr>
							<td style="width: 180px;">Name:</td>
							<td>{{ $applicant->firstname }} {{ $applicant->middlename }} {{ $applicant->lastname }} {{ $applicant->suffix }}, </td>
						</tr>
						<tr>
							<td>Place & Date of Birth:</td>
							<td>{{ $applicant->birthplace }}, {{ date('d-M-Y', strtotime($applicant->birthdate)) }}</td>
						</tr>
						<tr>
							<td>Age:</td>
							<td>{{ getAge($applicant->birthdate) }}</td>
						</tr>
						<tr>
							<td>Sex:</td>
							<td>{{ $applicant->sex }}</td>
						</tr>
						<tr>
							<td>Civil Status:</td>
							<td>{{ $applicant->civil_status }}</td>
						</tr>
						<tr>
							<td>Email Address:</td>
							<td>{{ $applicant->email }}</td>
						</tr>
						<tr>
							<td>Mobile Number:</td>
							<td>{{ $applicant->primary_mobile }} {{ $applicant->secondary_mobile ? '/ ' .$applicant->secondary_mobile : '' }}</td>
						</tr>
						<tr>
							<td>Landline:</td>
							<td>{{ $applicant->landline }} </td>
						</tr>
						<tr>
							<td>
								Height : {{ $applicant->height }}
							</td>
							<td>
								Weight : {{ $applicant->weight }}
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="col-sm-3">
                <div>../{{ public_path('/uploads/users/photo/' . $applicant->user_id . '/' . $applicant->photo) }}</div>
				<div class="image-cont">
					@if($applicant->photo)
						<img src="../{{ public_path('/uploads/users/photo/' . $applicant->user_id . '/' . $applicant->photo) }}" width="100%" alt="">
					@else
						<img src="../{{ public_path('/template/images/noimage.jpg') }}" width="100%" alt="">
					@endif
				</div>
			</div>
			<div class="clear"></div>
		</div>

		<div class="divider"></div>
		<section>
			<h4>PRESENT ADDRESS</h4>
			<div>
				{{ $present_address->house_no }}, {{ $present_address->barangay }}, {{ $present_address->municipality }}, {{ $present_address->province }}
			</div>
		</section>

		@if($applicant->same_address)
		<section class="mt-15">
			<h4>PERMANENT ADDRESS</h4>
			<div>
				{{ $present_address->house_no }}, {{ $present_address->barangay }}, {{ $present_address->municipality }}, {{ $present_address->province }}
			</div>
		</section>
		@else
			@if(is_object($permanent_address))
			<section class="mt-15">
				<h4>PERMANENT ADDRESS</h4>
				<div>
					{{ $present_address->house_no }}, {{ $present_address->barangay }}, {{ $present_address->municipality }}, {{ $present_address->province }}
				</div>
			</section>
			@endif
		@endif

		@if(is_object($education)) 
		<div class="divider"></div>
		<section>
				<h4>EDUCATIONAL ATTAINMENT</h4>
				<table width="100%">
					<tr>
						<td style="width: 170px;">Highest Educational Level : </td>
						<td>
							{{ $education->highest_educational_level }}
						</td>
					</tr>
					<tr>
						<td style="width: 170px;">School/University : </td>
						<td>
							{{ $education->school }}
						</td>
					</tr>
					<tr>
						<td style="width: 170px;">Year Graduated : </td>
						<td>
							{{ $education->year_graduated }}
						</td>
					</tr>
					@if($education->course)
					<tr>
						<td style="width: 170px;">Course : </td>
						<td>
							{{ $education->course }}
						</td>
					</tr>
					@endif
					@if($education->awards)
					<tr>
						<td style="width: 170px;">Awards : </td>
						<td>
							{{ $education->awards }}
						</td>
					</tr>
					@endif
				</table>
			</section>
		@endif

		@if(count($trainings))
		<div class="divider"></div>
		<table width="100%">
			<tr class="text-left">
				<th>Training</th>
				<th>Duration of Course</th>
				<th>Institution</th>
				<th>Certificates</th>
				<th>Completed</th>
			</tr>
			@foreach($trainings as $t)
			<tr>
				<td>
					{{ $t->training }}
				</td>
				<td>
					{{ date('m/d/Y', strtotime($t->start_date)) }} - {{ date('m/d/Y', strtotime($t->end_date)) }}
				</td>
				<td>
					{{ $t->institution }}
				</td>
				<td>
					{{ $t->certificates }}
				</td>
				<td>
					{{ $t->completed ? 'Yes' : 'No' }}
				</td>
			</tr>
			@endforeach
		</table>
		@endif

		@if(count($eligibilities))
		<div class="divider"></div>
		<table width="100%">
			<tr class="text-left">
				<th>Career</th>
				<th>License Number</th>
				<th>Expiry Date</th>
			</tr>
			@foreach($eligibilities as $e)
			<tr>
				<td>{{ $e->career }}</td>
				<td>{{ $e->license_number }}</td>
				<td>{{ date('m/d/Y', strtotime($e->expiry_date)) }}</td>
			</tr>
			@endforeach
		</table>
		@endif
		
		@if($language->matched)
			<div class="divider"></div>
			<section>
				<h4>LANGUAGE PROFICIENCY</h4>
				<ul class="vertical-list">
				@if($language->ielts)
					<li>International English Language Testing System (IELTS)</li>
				@endif
				@if($language->toefl)
					<li>Test of English as a Foreign Language (TOEFL)</li>
				@endif
				@if($language->tocfl)
					<li>Test of Chinese as Foreign Language (TOCFL)</li>
				@endif
				@if($language->jlpt)
					<li>Japanese Language Proficiency Test (JLPT)</li>
				@endif
				@if($language->topic)
					<li>Test of Proficiency in Korean (TOPIC)</li>
				@endif
				@if($language->others)
					<li>$language->specify</li>
				@endif
				@if($language->validity_date)
				<li>Validity Date : {{ date('m/d/Y', strtotime($language->validity_date)) }}</li>
				@endif
				</ul>
			</section>
		@endif

		@if($dialect->matched)
			<h4>DIALECTS SPOKEN</h4>
			<ul class="horizontal-list">
			@if($dialect->tagalog)
				<li>Tagalog</li>
			@endif

			@if($dialect->ilocano)
				<li>Ilocano</li>
			@endif

			@if($dialect->ilonggo)
				<li>Ilonggo</li>
			@endif

			@if($dialect->bikol)
				<li>Bikol</li>
			@endif

			@if($dialect->specify)
				<li>{{ $dialect->specify }}</li>
			@endif
			</ul>
		@endif

		@if(count($experiences))
		<div class="divider"></div>
		<h4>WORK EXPERIENCE</h4>
		<section>
			<table width="100%">
				<tr class="text-left">
					<th>Company</th>
					<th>Address</th>
					<th>Position</th>
					<th>Inclusive Dates</th>
					<th>Status</th>
				</tr>
				@foreach($experiences as $idx => $ex)
				<tr>
					<td>
						{{ $idx + 1 }}. {{ $ex->company }}
					</td>
					<td>
						{{ $ex->address }}
					</td>
					<td>
						{{ $ex->position }}
					</td>
					<td>
						{{$ex->start_date }} - {{ $ex->end_date }}
					</td>
					<td>
						{{ $ex->appointment_status }}
					</td>
				</tr>
				@endforeach
			</table>
		</section>
		@endif
		
		<div class="divider"></div>
		<h4>21st CENTURY SKILLS</h4>
		<section>
			<table class="text-sm" width="100%">
				<tr>
					<td><input type="checkbox" {{ $century_skills->innovation ? 'checked' : '' }}> Innovation</td>
					<td><input type="checkbox" {{ $century_skills->teamwork ? 'checked' : '' }}> Teamwork</td>
					<td><input type="checkbox" {{ $century_skills->multitasking ? 'checked' : '' }}> Multitasking</td>
					<td><input type="checkbox" {{ $century_skills->work_ethics ? 'checked' : '' }}> Work Ethics</td>
				</tr>
				<tr>
					<td><input type="checkbox" {{ $century_skills->creative_problem_solving ? 'checked' : '' }}> Creative Problem Solving</td>
					<td><input type="checkbox" {{ $century_skills->problem_solving ? 'checked' : '' }}> Problem Solving</td>
					<td><input type="checkbox" {{ $century_skills->critical_thinking ? 'checked' : '' }}> Critical Thinking</td>
					<td><input type="checkbox" {{ $century_skills->decision_making ? 'checked' : '' }}> Decision Making</td>
				</tr>
				<tr>
					<td><input type="checkbox" {{ $century_skills->planning_organizing ? 'checked' : '' }}> Planning Organizing</td>
					<td><input type="checkbox" {{ $century_skills->social_perceptiveness ? 'checked' : '' }}> Social Perceptiveness</td>
					<td><input type="checkbox" {{ $century_skills->english_functional_skill ? 'checked' : '' }}> English Functional Skill</td>
					<td><input type="checkbox" {{ $century_skills->english_comprehension ? 'checked' : '' }}> English Comprehension</td>
				</tr>
				<tr>
					<td><input type="checkbox" {{ $century_skills->self_motivation ? 'checked' : '' }}> Self Motivation</td>
					<td><input type="checkbox" {{ $century_skills->stress_tolerance ? 'checked' : '' }}> Stress Tolerance</td>
					<td><input type="checkbox" {{ $century_skills->math_functional_skill ? 'checked' : '' }}> Math Functional Skill</td>
				</tr>
			</table>
		</section>

		@if($technical_skills->matched)
			<div class="divider"></div>
			<h4>TECHNICAL SKILLS</h4>
			<section>
				<ul class="horizontal-list">
					@if($technical_skills->carpentry)
					<li>{{ ucwords('carpentry') }}</li>
					@endif
					
					@if($technical_skills->masonry)
					<li>{{ ucwords('masonry') }}</li>
					@endif
					
					@if($technical_skills->welding)
					<li>{{ ucwords('welding') }}</li>
					@endif
					
					@if($technical_skills->auto_mechanic)
					<li>{{ ucwords('auto_mechanic') }}</li>
					@endif
					
					@if($technical_skills->plumbing)
					<li>{{ ucwords('plumbing') }}</li>
					@endif
					
					@if($technical_skills->driving)
					<li>{{ ucwords('driving') }}</li>
					@endif
					
					@if($technical_skills->gardening)
					<li>{{ ucwords('gardening') }}</li>
					@endif
					
					@if($technical_skills->tailoring)
					<li>{{ ucwords('tailoring') }}</li>
					@endif
					
					@if($technical_skills->photography)
					<li>{{ ucwords('photography') }}</li>
					@endif
					
					@if($technical_skills->hairdressing)
					<li>{{ ucwords('hairdressing') }}</li>
					@endif
					
					@if($technical_skills->cooking)
					<li>{{ ucwords('cooking') }}</li>
					@endif
					
					@if($technical_skills->baking)
					<li>{{ ucwords('baking') }}</li>
					@endif
					
					@if($technical_skills->specify)
					<li>{{ ucwords($technical_skills->specify) }}</li>
					@endif
					</ul>
			</section>
		@endif
		
		@if($disability->matched > 0)
		<div class="divider"></div>
		<section>
			<h4>DISABILITIES</h4>
			<ul class="horizontal-list">
				@if($disability->visual)
				<li>Visual</li>
				@endif
				@if($disability->hearing)
				<li>Hearing</li>
				@endif
				@if($disability->speech)
				<li>Speech</li>
				@endif
				@if($disability->physical)
				<li>Physical</li>
				@endif
				@if($disability->others)
				<li>{{ $disability->specify }}</li>
				@endif
			</ul>
		</section>
		@endif
		
		<section class="footer">
			<div class="row">
				<div class="col-sm-6">
					<table width="100%">
						<tr>
							<td style="width: 70%;">
								<br>
								<div class="text-center">{{ strtoupper($applicant->firstname) }} {{ strtoupper($applicant->lastname) }}</div>
								<div class="border-top text-center pa-5">Applicant</div>
							</td>
							<td class="pl-15">
								<br>
								<div class="text-center"><br></div>
								<div class="border-top text-center pa-5">Date</div>
							</td>
						</tr>
					</table>
				</div>
				<div class="col-sm-6">
					<div class="text-right">
						<img src="{{ public_path('/template/images/square-logo.png') }}" height="60" alt="">
					</div>
				</div>
			</div>
		</section>
	</body>
</html>