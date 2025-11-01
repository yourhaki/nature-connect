<?php

namespace App\Http\Controllers;

use App\Models\ActivityRegistration;
use App\Models\Feedback;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function feedback(ActivityRegistration $activity)
    {
        return view('feedback.index', [
            'activity' => $activity,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function submitFeedback(Request $request)
    {
        $request->validate([
            'registered_activity_id' => 'required|exists:activity_registrations,id',
            'feedback' => 'required|string|max:2000',
        ]);

        Feedback::create([
            'registered_activity_id' => $request->registered_activity_id,
            'user_id' => $this->user->id,
            'feedback' => $request->feedback,
        ]);

        return back()->with('success', 'Thank you for your feedback!');
    }
}
