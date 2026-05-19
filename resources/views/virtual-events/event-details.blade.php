@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Virtual Events for {{ ucfirst($event_type) }} Job Fair
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Mega Virtual Event</li>
  </ol>
</section>
<section class="content container-fluid" ng-controller="virtualEventMegaDetailsController">
	<form action="" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="row">
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                    Details
                    </div>
                    <div class="box-body">
                        @if($event_type == 'exclusive')
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Company</label>
                                    <select name="company_id" class="form-control input-sm">
                                        @foreach($companies as $c)
                                        <option value="{{ $c->id }}">{{ $c->company_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Event ID</label>
                                    <input type="text" placeholder="Enter Event ID" class="form-control input-sm" name="event_id" required/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Event Title</label>
                                    <input type="text" placeholder="Enter Event Title" class="form-control input-sm" name="title" required/>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">Start Date</label>
                                    <input type="date" class="form-control input-sm" name="start_date" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">End Date</label>
                                    <input type="date" class="form-control input-sm" name="end_date" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">Start Time</label>
                                    <input type="time" class="form-control input-sm" name="start_time" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">End Time</label>
                                    <input type="time" class="form-control input-sm" name="end_time" required />
                                </div>
                            </div>
                            <!-- <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Duration</label>
                                    <input type="number" class="form-control input-sm" name="duration"/>
                                </div>
                            </div> -->
                        </div>

                        <div class="form-group">
                            <label for="">Description</label>
                            <textarea rows="5" class="form-control input-sm" placeholder="Enter Description" name="description" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="">Rotating Text</label>
                            <textarea rows="5" class="form-control input-sm" placeholder="Enter Rotating Text" name="rotating_text" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="">Poster (620x280)</label>
                            <input type="file" class="form-control input-sm" name="poster" />
                        </div>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h1 class="box-title">Banner Settings</h1>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Top Left (500x100)</label>
                                    <input type="file" class="form-control input-sm" name="banner_top_left" />
                                </div>  
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Top Middle (500x100)</label>
                                    <input type="file" class="form-control input-sm" name="banner_top_center" />
                                </div>  
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Top Right (500x100)</label>
                                    <input type="file" class="form-control input-sm" name="banner_top_right" />
                                </div>  
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Right Sidebar (250x300)</label>
                                    <input type="file" class="form-control input-sm" name="banner_right" />
                                </div>
                            </div>
                        </div>     

                        @if($event_type == 'mega')
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Major Sponsor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_major_sponsor" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Minor Sponsor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_minor_sponsor" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Exhibitor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_exhibitor" />
                                </div>
                            </div>
                        </div>
                        @endif     
                    </div>
                    <div class="box-footer text-right">
                        <button class="btn btn-primary">
                            <i class="fa fa-check"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>
@endsection