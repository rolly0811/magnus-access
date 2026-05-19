@extends('layouts.admin')
@section('content')
<div ng-controller="userDatabaseCtrl">
    <section class="content-header">
        <h1>
            User Database
        </h1>
        <ol class="breadcrumb">
            <li><a href="/companies/list"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="/events/list"><i class="fa fa-user"></i> User Database</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content container-fluid">
        <table class="table table-bordered">
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Contact Number</th>
            </tr>
            <tr>

            </tr>
        </table>
    </section>
</div>
@endsection