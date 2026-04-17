<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\ZombieEvent;
use App\Models\ZombieMatch;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function eat(Request $request)
    {
        $request->validate(['survivor_id' => 'required|exists:users,id']);

        $zombieId   = $request->user()->id;
        $survivorId = $request->survivor_id;

        // Validate zombie is a zombie
        $zombieProfile   = Profile::where('user_id', $zombieId)->firstOrFail();
        $survivorProfile = Profile::where('user_id', $survivorId)->firstOrFail();

        if ($zombieProfile->type !== 'zombie') {
            return response()->json(['message' => 'You must be a zombie to eat someone'], 422);
        }
        if ($survivorProfile->type !== 'survivor') {
            return response()->json(['message' => 'Target must be a survivor'], 422);
        }
        if ($survivorProfile->status === 'dead') {
            return response()->json(['message' => 'Survivor is already dead'], 422);
        }

        // Check match exists
        $u1    = min($zombieId, $survivorId);
        $u2    = max($zombieId, $survivorId);
        $match = ZombieMatch::where('user1_id', $u1)->where('user2_id', $u2)->first();

        if (! $match) {
            return response()->json(['message' => 'No match found between these users'], 422);
        }

        // Update survivor status
        $survivorProfile->update(['status' => 'dead']);

        // Record event
        $event = ZombieEvent::create([
            'zombie_id'   => $zombieId,
            'survivor_id' => $survivorId,
            'match_id'    => $match->id,
            'type'        => 'eat',
        ]);

        return response()->json(['message' => 'Nom nom! Survivor has been eaten 🧟', 'event' => $event]);
    }
}
