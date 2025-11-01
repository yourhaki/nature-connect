<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\Certificate;
use App\Models\Feedback;
use App\Models\Group;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function index()
    {
        $registeredActivities = ActivityRegistration::with('activity')
            ->where('user_id', $this->user->id)
            ->latest()
            ->get();

        return view('activities.index', [
            'activities' => $registeredActivities,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function activity(Activity $activity)
    {

        return view('user.register-activity', [
            'activity' => $activity,
            'user' => $this->user,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }

    public function registerActivity(Request $request)
    {

        $validated = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'activity_id'          => 'required:exists:activities',
            'firstName'            => 'required|string|max:255',
            'lastName'             => 'required|string|max:255',
            'email'                => 'required|email|max:255',
            'contactNumber'        => 'required|digits_between:7,15',
            'emergency_full_name'  => 'required|string|max:255',
            'emergency_email'      => 'required|email|max:255',
        ]);

        $alreadyRegistered = ActivityRegistration::where('user_id', $validated['user_id'])
            ->where('activity_id', $validated['activity_id'])
            ->exists();

        if ($alreadyRegistered) {
            return back()->withErrors(['message' => 'You are already registered for this activity.']);
        }

        ActivityRegistration::create([
            'activity_id'          => $validated['activity_id'],
            'user_id'              => $validated['user_id'],
            'contact_number'       => $validated['contactNumber'],
            'emergency_full_name'  => $validated['emergency_full_name'],
            'emergency_email'      => $validated['emergency_email'],
        ]);

        return redirect()->route('user.dashboard')->with('success', 'You have successfully registered for the activity!');
    }

    public function tracker(ActivityRegistration $activity)
    {

        $alreadyTimeIn = Certificate::where('user_id', $this->user->id)
            ->where('registered_activity_id', $activity->id)
            ->first();

        $certificate = Certificate::where('user_id', $this->user->id)
            ->where('registered_activity_id', $activity->id)
            ->first();

        $hasFeedback = Feedback::where('registered_activity_id', $activity->id)
            ->where('user_id', $this->user->id)
            ->exists();

        return view('activities.tracker', [
            'activity' => $activity,
            'user' => $this->user,
            'alreadyTimeIn' => $alreadyTimeIn,
            'certificate' => $certificate,
            'hasFeedback' => $hasFeedback,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function trackerTimeIn(Request $request)
    {
        $validated = $request->validate([
            'registered_activity_id' => 'required|exists:activity_registrations,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ]);

        $existing = Certificate::where('user_id', $this->user->id)
            ->where('registered_activity_id', $validated['registered_activity_id'])
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already timed in for this activity.');
        }

        Certificate::create([
            'user_id' =>  $this->user->id,
            'registered_activity_id' =>  $validated['registered_activity_id'],
            'date_time_in' => $validated['date'],
            'time_in' => $validated['time'],
        ]);

        return redirect()->back()->with('success', 'Your time in is successfully recorded.');
    }
    public function trackerProof(Request $request)
    {
        $validated = $request->validate([
            'registered_activity_id' => 'required|exists:activity_registrations,id',
            'proof' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $proofPath = $request->file('proof')->store('proof_uploads', 'public');

        $certificate = Certificate::where('user_id', $this->user->id)
            ->where('registered_activity_id', $validated['registered_activity_id'])
            ->first();

        if (!$certificate) {
            return redirect()->back()->with('error', 'Certificate record not found.');
        }

        $certificate->proof = $proofPath;
        $certificate->save();

        return redirect()->back()->with('success', 'Your proof has been uploaded successfully.');
    }
}
