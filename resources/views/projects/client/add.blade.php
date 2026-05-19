@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    ACTIVATED PROJECT SUMMARY, SOA AND  COLLECTION SUMMARY
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li>
        <a href="/projects/requests/list">Project List</a>
    </li>
    <li class="active">New Project Request</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="clientProjectController">
	<div class="box box-primary">
    <div class="box-header with-border">
      Create Project Request
    </div>
    <div class="box-body">
        
    </div>
  </div>
</section>
@endsection