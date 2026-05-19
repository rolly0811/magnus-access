<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LoginPageConfig;
use App\CompanyIndustry;
use Session;

class SettingController extends Controller
{
    public function landingPage() {
        $config = LoginPageConfig::find(1);
        return view('setting.landing', ['config' => $config]);
    }

    public function save(Request $request) {
        if($request->scrollable_text) {
            $config = LoginPageConfig::find(1);
            $config->scrollable_text = $request->scrollable_text;
            $config->scrollable_text_color = $request->scrollable_text_color;

            if($request->hasFile('background_image')) {
                $background = $request->file('background_image');
                $filename = 'login-bg.' . $background->getClientOriginalExtension();
                $background->move(public_path('/uploads/config/login/background'), $filename);
                $config->background_image = $filename;
            }

            if($request->hasFile('vid_file')) {
                $video = $request->file('vid_file');
                $vid_filename = 'advertisement.' . $video->getClientOriginalExtension();
                $video->move(public_path('/uploads/config/login/video'), $vid_filename);
                $config->vid_file = $vid_filename;
            }

            if($request->hasFile('banner_one')) {
                $banner = $request->file('banner_one');
                $banner_filename = 'banner-one.' . $banner->getClientOriginalExtension();
                $banner->move(public_path('/uploads/config/login/banners'), $banner_filename);
                $config->banner_one = $banner_filename;
            }
            
            if($request->hasFile('banner_two')) {
                $banner = $request->file('banner_two');
                $banner_filename = 'banner-two.' . $banner->getClientOriginalExtension();
                $banner->move(public_path('/uploads/config/login/banners'), $banner_filename);
                $config->banner_two = $banner_filename;
            }

            if($request->hasFile('banner_three')) {
                $banner = $request->file('banner_three');
                $banner_filename = 'banner-three.' . $banner->getClientOriginalExtension();
                $banner->move(public_path('/uploads/config/login/banners'), $banner_filename);
                $config->banner_three = $banner_filename;
            }

            $config->save();

            Session::flash('success', 'Settings have been saved.');
        }
        else {
            Session::flash('error', 'Scrollable Text Field is Required.');
        }

        return redirect('/settings/login-page');
    }

    public function otherSettings() {
        return view('setting.other');
    }

    public function getOtherSettings() {
        $industries = CompanyIndustry::orderBy('id', 'ASC');

        return response()->json($industries->get());
    }
}
