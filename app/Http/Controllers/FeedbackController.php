<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function showFeedbackForm()
    {
        return view('feedback.create');
    }

    public function submitFeedback(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5'
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'rating' => $validated['rating'] ?? null
        ]);

        return back()->with('success', 'Thank you for your feedback!');
    }
}