<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        $tweets = $user->tweets()
            ->with(['likes'])
            ->latest()
            ->get();
        
        $totalTweets = $user->tweets()->count();
        $totalLikes = $user->tweets()->withCount('likes')->get()->sum('likes_count');
        
        return view('profile.show', compact('user', 'tweets', 'totalTweets', 'totalLikes'));
    }
}
