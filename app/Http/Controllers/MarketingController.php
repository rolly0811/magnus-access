<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateMarketingRequest;
use App\Marketing;
use Illuminate\Http\Request;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Facades\File;

class MarketingController extends Controller
{
    public function index(Request $request) {
        $marketing_tips = Marketing::orderBy('id', 'DESC');
        $active = null;
        if($request->has('id')) {
            $active = Marketing::find($request->id);
        }
        return view('marketing.index', ['marketing_tips' => $marketing_tips->get(), 'active' => $active]);
    }

    public function view($id) {
        $tip = Marketing::find($id);

        return view('marketing.view', ['tip' => $tip]);
    }

    public function create() {
        return view('marketing.add');
    }

    public function save(Request $request) {
        $marketing = new Marketing();
        $marketing->title = $request->title;
        $marketing->content = $request->content;
        $marketing->image = "temp";
        $marketing->save();

        $image = $request->file('image');
        $filename = 'banner.' . $image->getClientOriginalExtension();
        $image->move(public_path('/uploads/marketing/' . $marketing->id), $filename);

        $marketing = Marketing::find($marketing->id);
        $marketing->image = '/uploads/marketing/' . $marketing->id . '/' . $filename;
        $marketing->save();

        return redirect('/marketing');
    }

    public function delete($id) {
        $marketing = Marketing::find($id);
        $marketing->delete();

        File::deleteDirectory(public_path('/uploads/marketing/' . $id));

        return redirect('/marketing');
    }
    
}
