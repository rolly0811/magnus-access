<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Country;

class CountryController extends Controller
{
    function saveCountries() {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://restcountries.eu/rest/v2/all?fields=name;alpha2Code");

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $output = curl_exec($ch);
        curl_close($ch);  

        $countries = json_decode($output);

        $response = [];
        foreach($countries as $c) {
            $country = new Country();
            $country->country_name = $c->name;
            $country->country_code = $c->alpha2Code;
            $country->save();

            $response[] = $country;
        }

        return response()->json($response, 200);
    }
}
