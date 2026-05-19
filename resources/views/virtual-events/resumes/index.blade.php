@extends('layouts.admin')
@section('content')
    <section class="content container-fluid relative">
        <div class="box box-primary">
            <div class="box-header with-border">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="box-title">Event Title : {{ $project->event_id }}</h1>
                        <div>Project Code : <strong>Project Code</strong></div>
                        <div>
                            Company :<strong> {{ $project->company_name }}</strong> | 
                            {{ $project->package_type == 1 ? 'Major Sponsor' : ($project->package_type == 2 ? 'Minor Sponsor' : 'Exhibitor') }}
                        </div>
                        <div>{{ $project->start_date }} to {{ $project->end_date }}</div>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="form-group">
                    <label for="">Search</label>
                    <input type="text" class="form-control" placeholder="Search applicants or skills">
                </div>
                <div class="form-group">
                    <a class="btn btn-primary">Sync Resumes</a>
                </div>
            </div>
        </div>
    </section>
@endsection