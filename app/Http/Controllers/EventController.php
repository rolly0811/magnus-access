<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\JobFairCategory;
use App\Event;
use App\EventDate;
use App\Company;
use Auth;
use DB;
use File;

class EventController extends Controller
{
    public function getEventProperties() {
        $category = JobFairCategory::where('id', '<=', 4);
        $companies = Company::orderBy('company_name', 'ASC');

        return response()->json([
            'categories' => $category->get(),
            'companies' => $companies->get()
        ]);
    }

    public function index() {
        return view('events.index');
    }

    public function add() {
        return view('events.add');
    }

    public function edit($id) {
        return view('events.edit');
    }

    public function getEventDetails($id) {
        $categories = JobFairCategory::where('id', '<=', 4)->orderBy('id', 'ASC');
        $companies = Company::orderBy('company_name', 'ASC');
        $event = Event::find($id);
        $event_dates = EventDate::where('event_id', $id);
        return response()->json([
                'details' => $event, 
                'dates' => $event_dates->get(), 
                'categories' => $categories->get(),
                'companies' => $companies->get()
        ], 200, [], JSON_NUMERIC_CHECK);
    }

    public function getEvents(Request $request) {
        $events = DB::table('events as e')
            ->leftJoin('event_dates as d', 'e.id', '=', 'd.event_id')
            ->leftJoin('companies as c', 'c.id', '=', 'e.company_id')
            ->leftJoin('job_fair_categories as cat', 'cat.id', '=', 'e.category_id')
            ->groupBy('e.id')
            ->select(
                'c.logo',
                'c.company_name', 
                'cat.description as category', 
                'e.*', DB::raw('group_concat(DATE_FORMAT(d.event_date, "%b-%d")) as dates'), DB::raw('group_concat(DATE_FORMAT(d.event_date, "%Y-%m-%d")) as full_dates'));
        if($request->has('category')) {
            $events->where('e.category_id', $request->category);
        }

        if($request->has('status')) {
            if($request->status == 'active') {
                $events->where('d.event_date', '>=', date('Y-m-d'));
            }
        }
        
        $events->orderBy('e.id', 'DESC');

        return response()->json($events->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function addEvent(Request $request) {
        if($request->hasFile('banner')) {
            //Validate required data
            $validator = $request->validate($validator_data = [
                'category_id' => 'required',
                'event_id' => 'required',
                'title' => 'required',
                'location' => 'required',
                'description' => 'required',
                'status' => 'required',
                'time_from' => 'required',
                'time_to' => 'required'
            ]);

            //if all the data is valid
            if($validator) {
                $event = new Event;
                $event->category_id = $request->category_id;
                $event->company_id = $request->company_id ? $request->company_id : 0;
                $event->event_id = $request->event_id;
                $event->title = $request->title;
                $event->banner = null;
                $event->location = $request->location;
                $event->description = $request->description;
                $event->time_from = date('h:i A', strtotime($request->time_from));
                $event->time_to = date('h:i A', strtotime($request->time_to));
                $event->added_by = Auth::user()->name;
                $event->save(); 
                
                //Get the uploaded file details
                $file = $request->file('banner');
                $filename = base64_encode(base64_encode($event->id)) . '.' . strtolower($file->getClientOriginalExtension());
                $file->move(public_path('/uploads/events/' . $event->id), $filename);

                $event_update = Event::find($event->id);
                $event_update->banner = $filename;
                $event_update->save();

                $response = [
                    'event' => $event_update,
                    'dates' => []
                ];
                $dates = json_decode($request->dates);
                foreach($dates as $d) {
                    $date_str = $d->date;
                    $date = date('Y-m-d', strtotime($date_str));

                    $event_date = new EventDate();
                    $event_date->event_id = $event->id;
                    $event_date->event_date = $date;
                    $event_date->save();

                    $response['dates'][] = $event_date;
                }

                return response()->json([
                    'status' => 'success',
                    'details' => $response
                ]);
            }
            else {
                return response()->json([
                    'status' => 'failed', 
                    'errors' => $validator->errors()
                ]);
            }
        }
        else {
            if($request->category_id != 2) {
                return response()->json([
                    'status' => 'failed', 
                    'errors' => 'Banner is required'
                ]);
            }
            else {
                //Validate required data
                $validator = $request->validate($validator_data = [
                    'category_id' => 'required',
                    'event_id' => 'required',
                    'title' => 'required',
                    'location' => 'required',
                    'description' => 'required',
                    'status' => 'required',
                    'company_id' => 'required',
                ]);

                if($validator) {
                    $event = new Event;
                    $event->category_id = $request->category_id;
                    $event->company_id = $request->company_id;
                    $event->event_id = $request->event_id;
                    $event->title = $request->title;
                    $event->banner = null;
                    $event->location = $request->location;
                    $event->description = $request->description;
                    $event->time_from = $request->time_from ? date('h:i A', strtotime($request->time_from)) : '';
                    $event->time_to = $request->time_to ? date('h:i A', strtotime($request->time_to)) : '';
                    $event->added_by = Auth::user()->name;
                    $event->save(); 

                    $response = [
                        'event' => $event,
                        'dates' => []
                    ];

                    $dates = json_decode($request->dates); //Convert Json Date to Array
                    foreach($dates as $d) { //Iterate the event dates
                        $date = date('Y-m-d', strtotime($d->date));
    
                        $event_date = new EventDate();
                        $event_date->event_id = $event->id;
                        $event_date->event_date = $date;
                        $event_date->save();
    
                        $response['dates'][] = $event_date;
                    }
    
                    return response()->json([
                        'status' => 'success',
                        'details' => $response
                    ]);
                }
            }
        }
    }

    public function updateEvent($id, Request $request) {
        $validator = $request->validate([
            'event_id' => 'required',
            'title' => 'required',
            'location' => 'required',
            'status' => 'required'
        ]);

        if($validator) {
            $event = Event::find($id);

            if($request->category_id != 2) { //If category is not exclusive
                if($request->hasFile('banner')) {
                    File::delete(public_path('/uploads/events/' . $id . '/' . $event->banner));
                    $file = $request->file('banner');
                    $filename = base64_encode(base64_encode($event->id)) . '.' . strtolower($file->getClientOriginalExtension());
                    $file->move(public_path('/uploads/events/' . $id), $filename);
    
                    $event->banner = $filename;
                }
                $event->company_id = 0;
            }
            else { //If category is exclusive
                $event->banner = null;
                $event->company_id = $request->company_id;
            }

            $event->category_id = $request->category_id;
            $event->event_id = $request->event_id;
            $event->title = $request->title;
            $event->location = $request->location;
            $event->status = $request->status;
            $event->time_from = date('h:i A', strtotime($request->time_from));
            $event->time_to = date('h:i A', strtotime($request->time_to));
            $event->save();

            $date_ids = [];
            $dates = json_decode($request->dates);
            foreach($dates as $d) {
                $date = date('Y-m-d H:i:00', strtotime($d->date));

                if($d->id) {
                    $event_date = EventDate::find($d->id);
                }
                else {
                    $event_date = new EventDate();
                }
                
                $event_date->event_id = $event->id;
                $event_date->event_date = $date;
                $event_date->save();

                $date_ids[] = $event_date->id;
            }

            $delete_events = EventDate::whereNotIn('id', $date_ids)
                ->where('event_id', $id)
                ->delete();

            return response()->json([
                'status' => 'success', 
                'data' => $event
            ]);
        }

        return response()->json([
            'status' => 'failed', 
            'errors' => $validator->errors()
        ]);
    }

    public function deleteEvent($id) {
        $event = Event::find($id);
        $event->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function getProjectCategories() {
        $categories = JobFairCategory::get();
        return response()->json($categories);
    }

    
}
