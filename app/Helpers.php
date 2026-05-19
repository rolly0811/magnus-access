<?php

use App\Company;

function getAge($birthdate)
{
	$now = date_create(date('Y-m-d'));
	$birthdate = date_create($birthdate);

	$days = date_diff($now, $birthdate, true);

	return $days->format('%y');
}

function getCompany($id) {
	$company = Company::find($id);
	return $company->company_name;
}

function getApplicantHost() {
	$host = env('APPLICANT_HOST');
	return $host;
}