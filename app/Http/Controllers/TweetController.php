<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function index()
    {
        $tweets = Tweet::with(['user', 'likes'])
            ->latest()
            ->get();
        
        return view('tweets.index', compact('tweets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:280',
        ]);

        Auth::user()->tweets()->create([
            'content' => $request->content,
        ]);

        return redirect()->route('tweets.index')->with('success', 'Tweet posted successfully!');
    }

    public function edit(Tweet $tweet)
    {
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('tweets.edit', compact('tweet'));
    }

    public function update(Request $request, Tweet $tweet)
    {
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet->update([
            'content' => $request->content,
            'is_edited' => true,
        ]);

        return redirect()->route('tweets.index')->with('success', 'Tweet updated successfully!');
    }

    public function destroy(Tweet $tweet)
    {
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $tweet->delete();

        return redirect()->route('tweets.index')->with('success', 'Tweet deleted successfully!');
    }
}
