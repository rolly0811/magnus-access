@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="virtualEventVisitorController">
	<div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Virtual Room Visitors</h1>
        </div>
        <div class="box-body">
            <div class="company-info">
                <div class="logo">
                    <img src="/uploads/companies/@{{ company.id }}/@{{ company.logo }}" width="200">
                </div>
                <div class="company-details">
                    <h3>@{{ company.company_name }}</h3>
                    <div>
                        @{{ company.office_address }}, @{{ company.office_municipality }}, @{{ company.office_province }}, @{{ company.office_country }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection