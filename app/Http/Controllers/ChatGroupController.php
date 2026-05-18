<?php

namespace App\Http\Controllers;

use App\Models\ChatGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->response('success', 'Chat group data retrieved successfully', ChatGroup::all(), 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new ChatGroup;
        $data->slug = Str::random();
        $data->user_id = $request->user()->id;

        $data->save();

        return $this->response('success', 'Chat group create successfully', $data, 200);
    }

    public function requestTitle(Request $request)
    {
        $groupchat = ChatGroup::where('slug', $request->slug)->first();
        $data = $groupchat->load('chats');
        $pertanyaan = $request->pertanyaan;
        $response = Http::post('http://127.0.0.1:8001/title', [
            'data' => $data->toJson() , 'pertanyaan' => $pertanyaan ]);
        $groupchat->text = $response["response"];
        $groupchat->update();
        return $this->response("success","Succesfully add title to the groupChat",$response , 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ChatGroup $groupchat)
    {
        return $this->response('success', 'Chat group data retrieved successfully', $groupchat->load('chats'), 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChatGroup $chatGroup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChatGroup $chatGroup)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChatGroup $chatGroup)
    {
        //
    }
}
