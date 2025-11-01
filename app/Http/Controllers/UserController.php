<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\Certificate;
use App\Models\GroupMember;
use App\NotificationClass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

class UserController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function dashboard()
    {
        $totalActivities = ActivityRegistration::with('activity')
            ->where('user_id', $this->user->id)
            ->count();

        $totalGroups = GroupMember::with('user')
            ->where('user_id', $this->user->id)
            ->count();

        $totalCertificates = Certificate::where('user_id', $this->user->id)
            ->count();

        return view('user.dashboard', [
            'user' => $this->user,
            'totalActivities' => $totalActivities,
            'totalGroups' => $totalGroups,
            'totalCertificates' => $totalCertificates,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function profile()
    {
        return view('user.profile', [
            'user' => $this->user
        ]);
    }
}
