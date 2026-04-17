<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $profile = $request->user()->profile;
        if (! $profile) {
            return response()->json(['message' => 'Profile not found'], 404);
        }
        return response()->json($profile);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'type'     => 'required|in:zombie,survivor',
            'bio'      => 'nullable|string',
            'age'      => 'nullable|integer|min:1|max:999',
            'location' => 'nullable|string',
            'avatar'   => 'nullable|image|max:5120',
        ]);

        $data = $request->only('name', 'type', 'bio', 'age', 'location');

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public', $filename);
            $data['avatar'] = $filename;
        }

        $profile = Profile::updateOrCreate(
            ['user_id' => $request->user()->id],
            $data
        );

        return response()->json($profile);
    }

    public function index(Request $request)
    {
        $myId = $request->user()->id;
        $excludeLikedOnly = $request->query('refresh', false);

        if ($excludeLikedOnly) {
            // Only exclude profiles I liked (not disliked ones)
            $likedIds = \App\Models\Swipe::where('swiper_id', $myId)
                ->where('direction', 'like')
                ->pluck('swiped_id');
            $profiles = Profile::with('user')
                ->where('user_id', '!=', $myId)
                ->whereNotIn('user_id', $likedIds)
                ->get();
        } else {
            // Normal: exclude all swiped
            $swipedIds = \App\Models\Swipe::where('swiper_id', $myId)->pluck('swiped_id');
            $profiles = Profile::with('user')
                ->where('user_id', '!=', $myId)
                ->whereNotIn('user_id', $swipedIds)
                ->get();
        }

        return response()->json($profiles);
    }
}
