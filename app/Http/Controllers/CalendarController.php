<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function index(Request $request)
    {
        $date = $request->input('date');

        $activities = Activity::when($date, function ($query, $date) {
            return $query->whereDate('date', $date);
        })
            ->whereNot('user_id', $this->user->id)
            ->latest()
            ->get();


        return view('user.calendar', [
            'user' => $this->user,
            'activities' => $activities,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
}
