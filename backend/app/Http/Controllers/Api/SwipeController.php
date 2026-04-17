<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Swipe;
use App\Models\ZombieMatch;
use Illuminate\Http\Request;

class SwipeController extends Controller
{
    public function swipe(Request $request)
    {
        $request->validate([
            'swiped_id' => 'required|exists:users,id',
            'direction' => 'required|in:like,dislike',
        ]);

        $swiperId = $request->user()->id;
        $swipedId = $request->swiped_id;

        if ($swiperId === $swipedId) {
            return response()->json(['message' => 'Cannot swipe yourself'], 422);
        }

        $existing = Swipe::where('swiper_id', $swiperId)->where('swiped_id', $swipedId)->first();
        if ($existing) {
            if ($existing->direction === 'dislike') {
                // Allow re-swiping a previously disliked profile
                $existing->update(['direction' => $request->direction]);
                $swipe = $existing;
            } else {
                return response()->json(['message' => 'Already liked this profile'], 422);
            }
        } else {
            $swipe = Swipe::create([
                'swiper_id' => $swiperId,
                'swiped_id' => $swipedId,
                'direction' => $request->direction,
            ]);
        }

        $matched = false;
        if ($request->direction === 'like') {
            $reciprocal = Swipe::where('swiper_id', $swipedId)
                ->where('swiped_id', $swiperId)
                ->where('direction', 'like')
                ->first();

            if ($reciprocal) {
                // Ensure consistent ordering
                $u1 = min($swiperId, $swipedId);
                $u2 = max($swiperId, $swipedId);
                ZombieMatch::firstOrCreate(['user1_id' => $u1, 'user2_id' => $u2]);
                $matched = true;
            }
        }

        return response()->json(['swipe' => $swipe, 'matched' => $matched]);
    }
}
