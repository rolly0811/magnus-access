@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Marketing Tip Details
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Details</li>
  </ol>
</section>

<!-- Main content -->
<section class="content container-fluid" ng-controller="marketingCtrl">
    <div class="row">
        <div class="col-sm-8">
            <div class="box">
                <div class="box-body">
                    <form action="/marketing" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="">Title</label>
                            <input type="text" class="form-control input-sm" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="">Content</label>
                            <textarea name="content" rows="5" class="form-control input-sm editor"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="">Image</label>
                            <input type="file" name="image" accept=".png,.jpg,.gif">
                        </div>
                        <div class="form-group text-right">
                            <button class="btn btn-sm btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
@endsection