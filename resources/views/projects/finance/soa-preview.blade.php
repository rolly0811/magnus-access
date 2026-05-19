@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="projectListController">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="box-title">SOA Details Details</div>
        </div>
        <div class="box-body">
            <div id="pdf-container">
                <iframe src="/projects/soa/pdf/{{ $id }}" style="width: 100%; height : 100%;" frameborder="0"></iframe>
            </div>
        </div>
        <div class="box-footer text-right">
            <a href="/projects/soa/edit/{{ $id }}" class="btn btn-warning">
                <i class="fa fa-edit"></i> Edit
            </a>
            &nbsp;
            <a href="/projects/requests/list" class="btn btn-primary">
                <i class="fa fa-check"></i> Continue
            </a>
        </div>
    </div>
</section>

<script>
    var body = window.innerHeight;
    document.getElementById('pdf-container').style.height = (body - 208) + 'px';
</script>
@endsection