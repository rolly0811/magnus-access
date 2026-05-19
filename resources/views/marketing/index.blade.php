@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Marketing Tips
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Details</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="marketingCtrl">
    <div class="box box-primary">
        <div class="box-body">
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="form-group text-right">
                        <a href="/marketing/create" class="btn btn-sm btn-primary">New</a>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <th>Title</th>
                            <th style="width: 50px;">Options</th>
                        </thead>
                        <tbody>
                            @foreach($marketing_tips as $tip)
                            <tr>
                                <td>
                                    <a href="/marketing?id={{ $tip->id }}">{{ $tip->title }}</a>
                                </td>
                                <td class="text-center">
                                    <a href="/marketing/{{ $tip->id }}/delete" class="btn btn-xs btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(is_object($active))
                <div class="col-sm-6 col-md-8">
                    <h1 class="text-center">{!! $active->title !!}</h1>
                    <div class="text-center">
                        <img src="{{ $active->image }}" alt="" style="max-width: 100%;">
                    </div>
                    {!! $active->content !!}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection