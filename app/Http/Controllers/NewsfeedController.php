<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Newsfeed;
use App\NewsfeedView;
use App\NewsfeedLike;
use App\NewsfeedComment;
use Auth;
use DB;
use File;

class NewsfeedController extends Controller
{
    public function index() {
        return view('newsfeed.index');
    }

    public function createPost(Request $request) {
        $newsfeed = new Newsfeed();
        $newsfeed->user_id = Auth::user()->id;
        $newsfeed->content = $request->content;
        $newsfeed->approved = 1;
        $newsfeed->save();

        if($request->media_type == 'photo') {
            if($request->hasFile('photos')) {
                $media_files = [];
                $photos = $request->file('photos');
                foreach($photos as $idx => $p) {
                    $filename = $idx . '.' . $p->getClientOriginalExtension();
                    $media_files[] = $idx . '.' . $p->getClientOriginalExtension();

                    $p->move('../../uploads/posts/' . $newsfeed->id, $filename);
                }

                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = 'photo';
                $newsfeed->media_file = json_encode($media_files);
                $newsfeed->save();
            }
            else {
                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = null;
                $newsfeed->save();
            }
        }
        elseif($request->media_type == 'video') {
            if($request->hasFile('video')) {
                $video = $request->file('video');

                $filename = '1.' . $video->getClientOriginalExtension();
                $media_files[] = $filename;

                $video->move('../../uploads/posts/' . $newsfeed->id, $filename);

                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = 'video';
                $newsfeed->media_file = json_encode($media_files);
                $newsfeed->save();
            }
            else {
                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = null;
                $newsfeed->save();
            }
        }
        elseif($request->media_type == 'video_link') {
            if($request->has('video_link')) {
                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = 'video_link';
                $newsfeed->media_file = json_encode([$request->video_link]);
                $newsfeed->save();
            }
            else {
                $newsfeed = Newsfeed::find($newsfeed->id);
                $newsfeed->media_type = null;
                $newsfeed->save();
            }
        }

        return redirect('/newsfeed-posts');
    }

    public function getPosts() {
        $newsfeed = NewsfeedView::orderBy('id', 'DESC');

        return response()->json($newsfeed->get(), 200, [], JSON_NUMERIC_CHECK);
    }

    public function viewComments($id) {
        $comments = DB::table('newsfeed_comments as c')
            ->leftJoin('users as u', 'u.id', '=', 'c.user_id')
            ->select('c.*', 'u.name', 'u.photo')
            ->where('c.newsfeed_id', $id);
        
        return response()->json($comments->get());
    }

    public function viewLikes($id) {
        $likes = DB::table('newsfeed_likes as l')
            ->leftJoin('users as u', 'u.id', '=', 'l.user_id')
            ->select('l.*', 'u.name', 'u.photo')
            ->where('c.newsfeed_id', $id);
        
        return response()->json($likes->get());
    }

    function approvePost($id) {
        $newsfeed = Newsfeed::find($id);
        $newsfeed->approved = 1;
        $newsfeed->save();
        
        return response()->json(['status' => 'approved'], 200);
    }

    function rejectPost($id) {
        $newsfeed = Newsfeed::find($id);
        $newsfeed->approved = 2;
        $newsfeed->save();
        
        return response()->json(['status' => 'rejected'], 200);
    }

    public function deletePost($id) {
        $newsfeed = Newsfeed::find($id);
        $newsfeed->delete();

        File::deleteDirectory('../../uploads/posts/' . $id);

        return response()->json([
            'status' => 'success'
        ]);
    }
}
