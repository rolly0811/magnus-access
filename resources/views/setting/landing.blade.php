    @extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
   LOGIN PAGE SETTINGS
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Login Page Settings</li>
  </ol>
</section>
<section class="content container-fluid">
    <div class="row">
        <div class="col-sm-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h1 class="box-title">Settings</h1>
            </div>
            <div class="box-body">
                @if(Session::has('error'))
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert">&times;</a>
                    {{ Session::get('error') }}
                </div>
                @endif

                @if(Session::has('success'))
                <div class="alert alert-success">
                    <a href="#" class="close" data-dismiss="alert">&times;</a>
                    {{ Session::get('success') }}
                </div>
                @endif
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="">Scrolling Text*</label>
                        <textarea name="scrollable_text" class="editor" cols="30" rows="10" name="scrolling_text">{{ $config->scrollable_text }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Scrolling Text Color*</label> 
                        <input type="color" value="{{ $config->scrollable_text_color }}" name="scrollable_text_color">
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Background Image* </label>
                                @if($config->background_image)
                                    (<a target="_blank" href="/uploads/config/login/background/{{ $config->background_image }}" class="text-sm">View</a>)
                                @endif
                                <input type="file" name="background_image">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="">Video*</label>
                                @if($config->vid_file)
                                    (<a target="_blank" href="/uploads/config/login/video/{{ $config->vid_file }}" class="text-sm">View</a>)
                                @endif
                                <input type="file" name="vid_file">
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="">Left Banner (500x70 pixels)* </label>
                                @if($config->banner_one)
                                    (<a target="_blank" href="/uploads/config/login/banners/{{ $config->banner_one }}" class="text-sm">View</a>)
                                @endif
                                <input type="file" name="banner_one">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="">Middle Banner (500x70 pixels)* </label>
                                @if($config->banner_two)
                                    (<a target="_blank" href="/uploads/config/login/banners/{{ $config->banner_two }}" class="text-sm">View</a>)
                                @endif
                                <input type="file" name="banner_two">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="">Right Banner (500x70 pixels)* </label>
                                @if($config->banner_three)
                                    (<a target="_blank" href="/uploads/config/login/banners/{{ $config->banner_three }}" class="text-sm">View</a>)
                                @endif
                                <input type="file" name="banner_three">
                            </div>
                        </div>
                    </div>
                    <hr />
                    <div class="text-right">
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</section>
@endsection