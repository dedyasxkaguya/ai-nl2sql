<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           return $this->response('success', 'chats data successfully retrieved', Chat::all() , 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ChatGroup $chatgroup)
    {
        $chat = new Chat;
        $response = Http::post('http://127.0.0.1:8001/ask', ['pertanyaan' => $request->queryInput]);

        $chat->chat_group_id = $chatgroup->id;

        $chat->chat = $request->queryInput;
        $chat->response = $response['response'];
        $chat->query = $query = $response['data'];

        $students = DB::select($query);

        $chat->save();

        return $this->response('success', 'Students data successfully retrieved', [
            'result' => $students,
            'response' => $chat->response,
            'query' => $chat->query,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chat $chat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chat $chat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chat $chat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chat $chat)
    {
        //
    }
}
