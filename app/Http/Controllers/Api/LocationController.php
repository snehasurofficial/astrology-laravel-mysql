<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class LocationController extends Controller
{
    public function get_state_list(Request $r){
        $country = Country::find($r->country_id);
        $data = $country->states;
        return response()->json(['status'=>true, 'message'=>'State Data Fetched Successfully', 'data'=>$data]);
    }

    public function get_city_list(Request $r){
        $states = State::find($r->state_id);
        $data = $states->cities;
        return response()->json(['status'=>true, 'message'=>'City Data Fetched Successfully', 'data'=>$data]);
    }
}
