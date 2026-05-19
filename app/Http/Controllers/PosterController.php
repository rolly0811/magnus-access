<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Poster;
use File;

class PosterController extends Controller
{
    protected function randomStr($length = 40) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function index() {
        return view('posters.index');
    }

    public function getPosters() {
        $posters = Poster::orderBy('page', 'ASC');
        return response()->json($posters->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function savePoster(Request $request) {
        if($request->hasFile('poster')) {
            $poster = new Poster();
            $poster->page = $request->page;
            $poster->redirection_link = $request->redirection_link;
            $poster->save();

            $file = $request->file('poster');
            $filename = $this->randomStr(40) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('../../uploads/posters/' . $poster->page . '/' . $poster->id), $filename);

            $poster = Poster::find($poster->id);
            $poster->poster = $filename;

            return redirect('/posters');
        }
        else {
            return redirect('/posters/add');
        }
    }

    public function add () {
        return view('posters.add');
    }

    public function edit ($id) {
        $poster = Poster::find($id);
        return view('posters.edit', [
            'poster' => $poster
        ]);
    }

    public function update ($id, Request $request) {
        $poster = Poster::find($id);
        if($request->hasFile('poster')) {
            if($poster->poster) {
                File::delete(public_path('../../uploads/posters/' . $poster->page . '/' . $poster->id . '/' . $poster->poster));
            }
            $file = $request->file('poster');
            $filename = $this->randomStr(40) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('../../uploads/posters/' . $poster->page . '/' . $poster->id), $filename);

            $poster->poster = $filename;
            
        }
        $poster->redirection_link = $request->redirection_link;
        $poster->page = $request->page;
        $poster->save();

        return redirect('/posters');
    }

    public function delete () {

    }
}
