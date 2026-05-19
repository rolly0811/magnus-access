@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="posterCtrl">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h1 class="box-title">Posters</h1>
        </div>
        <div class="box-body">
            <div class="form-group text-right">
                <a href="/posters/add" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add Poster
                </a>
            </div>
            <table class="table table-bordered">
                <tr class="bg-blue">
                    <th>Image</th>
                    <th>Page</th>
                    <th>Redirection Link</th>
                    <th>Action</th>
                </tr>
                <tr ng-repeat="(idx, p) in posters">
                    <td>
                        <div style="height: 40px; overflow:hidden">
                        <img height="40" src="https://magnusjobfair.com/uploads/posters/@{{ p.page }}/@{{ p.id }}/@{{ p.poster }}" alt=""></div>
                    </td>
                    <td>
                        @{{ p.page }}
                    </td>
                    <td>
                        <a target="_blank" href="@{{ p.redirection_link }}">@{{ p.redirection_link }}</a>
                    </td>
                    <td>
                        <a href="/posters/edit/@{{ p.id }}" class="btn btn-xs btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <button class="btn btn-xs btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <tr ng-if="posters.length == 0">
                    <td colspan="4">
                        No Records Found.
                    </td>
                </tr>
            </table>
        </div>
    </div>
</section>
@endsection