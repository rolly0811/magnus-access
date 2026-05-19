<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\BlockList;

class BlockListController extends Controller
{
    public function index() {
        return view('block-list.index');
    }

    public function getBlockList() {
        $list = BlockList::orderBy('created_at', 'DESC');
        return response()->json($list->get());

    }

    public function save(Request $request) {
        $params = json_decode($request->getContent());

        $checkDetails = BlockList::where('ip_address', $params->ip_address);
        if($checkDetails->count() == 0) {
            $blockDetails = new BlockList();
            $blockDetails->ip_address = $params->ip_address;
            $blockDetails->remarks = isset($params->remarks) ? $params->remarks : null;
            $blockDetails->added_by = Auth::user()->name;
            $blockDetails->save();

            return response()->json($blockDetails);
        }
        
        return response()->json([
            'status' => 'failed',
            'message' => 'IP Address already exists'
        ], 403);
    }

    public function update(Request $request) {
        $params = json_decode($request->getContent());
        $blockDetails = BlockList::find($params->id);
        $blockDetails->ip_address = $params->ip_address;
        $blockDetails->remarks = isset($params->remarks) ? $params->remarks : null;
        $blockDetails->save();

        return response()->json($blockDetails);
    }

    public function delete($id) {
        $blockDetails = BlockList::find($id);
        $blockDetails->delete();

        return response()->json([
            'status' => 'success'
        ]);
    }
}
