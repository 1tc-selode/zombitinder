<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\ZombieMatch;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request, $matchId)
    {
        $userId = $request->user()->id;
        $match  = ZombieMatch::where('id', $matchId)
            ->where(function ($q) use ($userId) {
                $q->where('user1_id', $userId)->orWhere('user2_id', $userId);
            })->firstOrFail();

        $messages = $match->messages()->with('sender.profile')->orderBy('created_at')->get();
        return response()->json($messages);
    }

    public function store(Request $request, $matchId)
    {
        $request->validate(['body' => 'required|string']);

        $userId = $request->user()->id;
        $match  = ZombieMatch::where('id', $matchId)
            ->where(function ($q) use ($userId) {
                $q->where('user1_id', $userId)->orWhere('user2_id', $userId);
            })->firstOrFail();

        $message = Message::create([
            'match_id'  => $match->id,
            'sender_id' => $userId,
            'body'      => $request->body,
        ]);

        return response()->json($message->load('sender.profile'), 201);
    }
}
