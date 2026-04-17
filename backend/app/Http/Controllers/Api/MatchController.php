<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ZombieMatch;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $matches = ZombieMatch::with(['user1.profile', 'user2.profile'])
            ->where('user1_id', $userId)
            ->orWhere('user2_id', $userId)
            ->get()
            ->map(function ($match) use ($userId) {
                $other = $match->user1_id === $userId ? $match->user2 : $match->user1;
                return [
                    'match_id'  => $match->id,
                    'partner'   => $other,
                    'profile'   => $other->profile,
                    'created_at' => $match->created_at,
                ];
            });

        return response()->json($matches);
    }
}
