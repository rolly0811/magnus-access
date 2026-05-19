@extends('layouts.admin')
@section('content')
<section class="content container-fluid" ng-controller="projectListController">
    <div class="box box-primary">
        <div class="box-header with-border">
            <div class="box-title">Quotation Details</div>
        </div>
        <div class="box-body">
            <div id="pdf-container">
                <iframe src="/companies/projects/quotation/{{ $code }}/pdf" style="width: 100%; height : 100%;" frameborder="0"></iframe>
            </div>
        </div>
        @if(Auth::user()->account_type == 'admin')
            @if($quotation->quotation_status == 1)
            <div class="box-footer text-right">
                <a href="/companies/projects/quotation/{{ $code }}/update/3" class="btn btn-warning" onclick="return confirm('Are you sure you want to request for a revision?')">
                    <i class="fa fa-refresh"></i> For Revision
                </a>
                &nbsp;
                <a href="/companies/projects/quotation/{{ $code }}/update/2" class="btn btn-primary" onclick="approveQuotation('{{ $code }}')">
                    <i class="fa fa-check"></i> Approve
                </a>
            </div>
            @endif
        @endif
    </div>
</section>

<script>
    var body = window.innerHeight;
    document.getElementById('pdf-container').style.height = (body - 208) + 'px';
</script>
@endsection