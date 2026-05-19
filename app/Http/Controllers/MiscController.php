<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\City;
use App\Province;
use App\Company;
use App\VirtualEvent;
class MiscController extends Controller
{
    public function getMasterList(Request $request) {
        $sources = explode(';', $request->s);

        $list = [];
        if(in_array('cities', $sources)) {
            $cities = City::orderBy('city_name', 'ASC');
            $list['cities'] = $cities->get();
        }

        if(in_array('provinces', $sources)) {
            $provinces = Province::orderBy('province_name', 'ASC');
            $list['provinces'] = $provinces->get();
        }

        if(in_array('companies', $sources)) {
            $companies = Company::orderBy('company_name', 'ASC');
            $list['companies'] = $companies->get();
        }

        if(in_array('virtual-events', $sources)) {
            $events = VirtualEvent::orderBy('start_date', 'DESC');

            if($request->filter == 'active') {
                $events->where('end_date', '>=', date('Y-m-d'));
            }
                
            $list['virtual_events'] = $events->get();
        }

        return response()->json($list);
    }
}
