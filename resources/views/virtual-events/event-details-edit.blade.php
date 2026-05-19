@extends('layouts.admin')
@section('content')
<section class="content-header">
  <h1>
    Virtual Events for Mega Job Fair
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i> Home</a></li>
    <li class="active">Mega Virtual Event</li>
  </ol>
</section>
<section class="content container-fluid">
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
                                        <option value="{{ $c->id }}" {{ $event->company_id == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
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
                                    <input type="text" placeholder="Enter Event ID" 
                                        class="form-control input-sm" 
                                        value="{{ $event->event_id }}"
                                        name="event_id" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="">Event Title</label>
                                    <input type="text" placeholder="Enter Event Title" 
                                        class="form-control input-sm" 
                                        value="{{ $event->event_title }}"
                                        name="title" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">Start Date</label>
                                    <input type="date" class="form-control input-sm" name="start_date" value="{{ $event->start_date }}" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">End Date</label>
                                    <input type="date" class="form-control input-sm" name="end_date" value="{{ $event->end_date }}" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">Start Time</label>
                                    <input type="time" class="form-control input-sm" name="start_time" value="{{ $event->start_time }}" required />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="">End Time</label>
                                    <input type="time" class="form-control input-sm" name="end_time" value="{{ $event->end_time }}" required />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="">Description</label>
                            <textarea rows="5" class="form-control input-sm" placeholder="Enter Description" name="description">{{ $event->description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="">Rotating Text</label>
                            <textarea rows="5" class="form-control input-sm" placeholder="Enter Rotating Text" name="rotating_text">{{ $event->rotating_text }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="">Poster (620x280)</label>
                            <input type="file" class="form-control input-sm" name="poster" />
                            @if($event->poster)
                            <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->poster }}">View Uploaded File</a></small>
                            @endif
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
                                    <input type="file" class="form-control input-sm" name="banner_top_left">
                                    @if($event->banner_top_left)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_top_left }}">View Uploaded File</a></small>
                                    @endif
                                </div>  
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Top Middle (500x100)</label>
                                    <input type="file" class="form-control input-sm" name="banner_top_center">
                                    @if($event->banner_top_center)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_top_center }}">View Uploaded File</a></small>
                                    @endif
                                </div>  
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Top Right (500x100)</label>
                                    <input type="file" class="form-control input-sm" name="banner_top_right">
                                    @if($event->banner_top_right)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_top_right }}">View Uploaded File</a></small>
                                    @endif
                                </div>  
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Right Sidebar (250x300)</label>
                                    <input type="file" class="form-control input-sm" name="banner_right">
                                    @if($event->banner_right)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_right }}">View Uploaded File</a></small>
                                    @endif
                                </div>
                            </div>
                        </div>    
                        
                        @if($event_type == 'mega')
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Major Sponsor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_major_sponsor">
                                    @if($event->banner_major_sponsor)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_major_sponsor }}">View Uploaded File</a></small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Minor Sponsor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_minor_sponsor">
                                    @if($event->banner_minor_sponsor)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_minor_sponsor }}">View Uploaded File</a></small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="">Exhibitor (300x60)</label>
                                    <input type="file" class="form-control input-sm" name="banner_exhibitor">
                                    @if($event->banner_exhibitor)
                                    <small><a target="_blank" href="https://magnusjobfair.com/uploads/virtual-events/{{ $event_type }}/{{ $event->id }}/{{ $event->banner_exhibitor }}">View Uploaded File</a></small>
                                    @endif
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